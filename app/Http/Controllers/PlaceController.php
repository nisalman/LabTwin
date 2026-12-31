<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaceRequest;
use App\Models\Place;
use Illuminate\Http\RedirectResponse;

class PlaceController extends Controller
{
    public function store(PlaceRequest $request): RedirectResponse
    {
        $place = Place::create($request->validated());
        $this->toast("{$place->name} added.");

        return to_route('locations');
    }

    public function update(PlaceRequest $request, Place $place): RedirectResponse
    {
        $place->update($request->validated());
        $this->toast('Changes saved.');

        return to_route('locations');
    }

    public function destroy(Place $place): RedirectResponse
    {
        if ($place->instruments()->exists()) {
            $this->toast("{$place->name} still holds instruments. Move them first.", 'error');

            return to_route('locations');
        }

        $place->delete();
        $this->toast("{$place->name} deleted.");

        return to_route('locations');
    }
}
