<?php

namespace App\Http\Controllers;

use App\Http\Resources\BuildingResource;
use App\Http\Resources\InstrumentResource;
use App\Models\Building;
use App\Models\Instrument;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $months = collect(range(11, 0))->map(fn (int $ago) => now()->startOfMonth()->subMonths($ago));
        $total = Instrument::count();
        $added = $this->perMonth('created_at', $months);

        // Old records may have no creation date, so count back from the total.
        $running = $total - array_sum($added);

        return Inertia::render('Dashboard', [
            'stats' => [
                'total' => $total,
                'added' => end($added),
                'old' => Instrument::whereDate('calibration_date', '<', now()->subYear())->count(),
            ],
            'growth' => $this->points($months, array_map(function (int $count) use (&$running) {
                return $running += $count;
            }, $added)),
            'calibrated' => $this->points($months, $this->perMonth('calibration_date', $months)),
            'buildings' => BuildingResource::collection(
                Building::with(['rooms' => fn ($rooms) => $rooms->withCount('instruments')->orderBy('name')])
                    ->orderBy('name')
                    ->get(),
            ),
            'recent' => InstrumentResource::collection(
                Instrument::with('place.room.building')->latest('updated_at')->limit(5)->get(),
            ),
            'calibrations' => InstrumentResource::collection(
                Instrument::with('place.room.building')
                    ->whereNotNull('calibration_date')
                    ->orderBy('calibration_date')
                    ->limit(5)
                    ->get(),
            ),
        ]);
    }

    /**
     * @param  Collection<int, Carbon>  $months
     * @return list<int>
     */
    private function perMonth(string $column, Collection $months): array
    {
        $counts = Instrument::query()
            ->where($column, '>=', $months->first())
            ->where($column, '<', now()->startOfMonth()->addMonth())
            ->pluck($column)
            ->countBy(fn ($date) => Carbon::parse($date)->format('Y-m'));

        return $months->map(fn (Carbon $month) => (int) $counts->get($month->format('Y-m'), 0))->values()->all();
    }

    /**
     * @param  Collection<int, Carbon>  $months
     * @param  array<int, int>  $values
     * @return list<array{label: string, value: int}>
     */
    private function points(Collection $months, array $values): array
    {
        return $months
            ->map(fn (Carbon $month, int $index) => ['label' => $month->format('M Y'), 'value' => $values[$index]])
            ->values()
            ->all();
    }
}
