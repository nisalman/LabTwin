<?php

namespace App\Http\Controllers;

use App\Http\Resources\BuildingResource;
use App\Http\Resources\InstrumentResource;
use App\Models\Building;
use App\Models\Instrument;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'buildings' => BuildingResource::collection(
                Building::with(['rooms' => fn ($rooms) => $rooms->withCount('instruments')->orderBy('name')])
                    ->orderBy('name')
                    ->get(),
            ),
            'recent' => InstrumentResource::collection(
                Instrument::with('place.room.building')->latest('updated_at')->limit(5)->get(),
            ),
            'calibrations' => InstrumentResource::collection(
                Instrument::whereNotNull('calibration_date')->orderBy('calibration_date')->limit(5)->get(),
            ),
        ]);
    }
}
