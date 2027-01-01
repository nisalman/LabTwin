<?php

namespace Tests\Feature;

use App\Models\Instrument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_counts_instruments_by_month(): void
    {
        $this->travelTo('2026-12-31 10:00');

        $create = fn (?string $created, string $calibrated) => Instrument::factory()
            ->create(['calibration_date' => $calibrated])
            ->forceFill(['created_at' => $created])
            ->saveQuietly();

        $create(null, '2024-05-01');
        $create('2026-03-10 08:00', '2025-12-30');
        $create('2026-12-01 00:00', '2026-12-31');
        $create('2026-12-31 09:00', '2026-02-28');

        $this->actingAsMember();

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('stats', ['total' => 4, 'added' => 2, 'old' => 2])
            ->has('growth', 12)
            ->where('growth.0', ['label' => 'Jan 2026', 'value' => 1])
            ->where('growth.2.value', 2)
            ->where('growth.11', ['label' => 'Dec 2026', 'value' => 4])
            ->where('calibrated.1', ['label' => 'Feb 2026', 'value' => 1])
            ->where('calibrated.11.value', 1)
            ->where('calibrations.0.calibration_date', '2024-05-01'));
    }

    public function test_it_works_without_instruments(): void
    {
        $this->actingAsMember();

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->where('stats', ['total' => 0, 'added' => 0, 'old' => 0])
            ->where('growth.11.value', 0));
    }
}
