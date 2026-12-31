<?php

namespace App\Http\Controllers;

use App\Http\Requests\BuildingRequest;
use App\Models\Building;
use Illuminate\Http\RedirectResponse;

class BuildingController extends Controller
{
    public function store(BuildingRequest $request): RedirectResponse
    {
        $building = Building::create($request->validated());
        $this->toast("{$building->name} added.");

        return to_route('locations');
    }

    public function update(BuildingRequest $request, Building $building): RedirectResponse
    {
        $building->update($request->validated());
        $this->toast('Changes saved.');

        return to_route('locations');
    }

    public function destroy(Building $building): RedirectResponse
    {
        if ($building->rooms()->exists()) {
            $this->toast("{$building->name} still has rooms. Move or delete them first.", 'error');

            return to_route('locations');
        }

        $building->delete();
        $this->toast("{$building->name} deleted.");

        return to_route('locations');
    }
}
