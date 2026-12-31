<?php

namespace App\Http\Controllers;

use App\Http\Resources\BuildingResource;
use App\Models\Building;
use Inertia\Inertia;
use Inertia\Response;

/** Buildings, rooms and places on one page. */
class LocationController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Locations', [
            'buildings' => BuildingResource::collection(
                Building::with([
                    'rooms' => fn ($rooms) => $rooms->withCount('instruments')->orderBy('name'),
                    'rooms.places' => fn ($places) => $places->withCount('instruments')->orderBy('name'),
                ])->orderBy('name')->get(),
            ),
        ]);
    }
}
