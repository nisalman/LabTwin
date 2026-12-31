<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstrumentRequest;
use App\Http\Resources\BuildingResource;
use App\Http\Resources\InstrumentResource;
use App\Models\Building;
use App\Models\Instrument;
use App\Models\Place;
use App\Support\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

class InstrumentController extends Controller
{
    /**
     * Public, so that a label can be looked up without an account. Browsing
     * the whole list without a search term needs a login.
     */
    public function index(Request $request): Response|RedirectResponse
    {
        $term = trim($request->string('q')->value());

        // A barcode scanner types the code and presses Enter: open the
        // instrument directly. Live search while typing leaves "open" out.
        if ($term !== '' && $request->boolean('open')) {
            $exact = Instrument::where('code', $term)->limit(2)->get();

            if ($exact->count() === 1) {
                return to_route('instruments.show', $exact->first());
            }
        }

        $instruments = $term !== '' || $request->user()
            ? InstrumentResource::collection(
                Instrument::with('place.room.building')
                    ->search($term)
                    ->orderBy('name')
                    ->paginate(25)
                    ->appends(['q' => $term ?: null]),
            )
            : null;

        return Inertia::render('instruments/Index', compact('instruments', 'term'));
    }

    public function show(Instrument $instrument): Response
    {
        return Inertia::render('instruments/Show', [
            'instrument' => new InstrumentResource($instrument->load('place.room.building')),
            'barcode' => $instrument->barcodeSvg(),
            // Only fetched when the move dialog opens.
            'locations' => Inertia::optional(fn () => $this->locations()),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('instruments/Form', [
            'instrument' => null,
            'locations' => $this->locations(),
        ]);
    }

    public function store(InstrumentRequest $request): RedirectResponse
    {
        $instrument = $this->save(new Instrument, $request);
        $this->toast("{$instrument->name} added.");

        return to_route('instruments.show', $instrument);
    }

    public function edit(Instrument $instrument): Response
    {
        return Inertia::render('instruments/Form', [
            'instrument' => new InstrumentResource($instrument->load('place.room.building')),
            'locations' => $this->locations(),
        ]);
    }

    public function update(InstrumentRequest $request, Instrument $instrument): RedirectResponse
    {
        $this->save($instrument, $request);
        $this->toast('Changes saved.');

        return to_route('instruments.show', $instrument);
    }

    /** Public: whoever scans a label may record where the instrument is now. */
    public function move(Request $request, Instrument $instrument): RedirectResponse
    {
        $validated = $request->validate(
            ['place_id' => ['required', 'exists:places,id']],
            ['place_id.*' => 'Choose a building, a room and a place.'],
        );

        $instrument->update($validated);
        $this->toast('Moved to '.Place::findOrFail($validated['place_id'])->name.'.');

        return to_route('instruments.show', $instrument);
    }

    public function labels(Request $request, Instrument $instrument): Response
    {
        $count = min(max($request->integer('count', 1), 1), 200);

        return Inertia::render('instruments/Labels', [
            'instrument' => new InstrumentResource($instrument),
            'barcode' => $instrument->barcodeSvg(),
            'count' => $count,
        ]);
    }

    public function destroy(Instrument $instrument): RedirectResponse
    {
        $instrument->delete();
        Photo::delete(Instrument::PHOTO_DIRECTORY, $instrument->image);
        $this->toast("{$instrument->name} deleted.");

        return to_route('instruments.index');
    }

    private function save(Instrument $instrument, InstrumentRequest $request): Instrument
    {
        $instrument->fill(Arr::except($request->validated(), 'photo'));

        if ($photo = $request->file('photo')) {
            $previous = $instrument->image;
            $instrument->image = Photo::store(Instrument::PHOTO_DIRECTORY, $photo, $instrument->name);
            Photo::delete(Instrument::PHOTO_DIRECTORY, $previous);
        }

        $instrument->save();

        return $instrument;
    }

    private function locations(): AnonymousResourceCollection
    {
        return BuildingResource::collection(
            Building::with([
                'rooms' => fn ($rooms) => $rooms->orderBy('name'),
                'rooms.places' => fn ($places) => $places->orderBy('name'),
            ])->orderBy('name')->get(),
        );
    }
}
