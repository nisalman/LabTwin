<?php

namespace Database\Factories;

use App\Models\Instrument;
use App\Models\Place;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Instrument> */
class InstrumentFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'code' => fake()->unique()->bothify('IKTS-####'),
            'inventory_number' => fake()->unique()->numerify('INV-#####'),
            'digital_resource' => fake()->url(),
            'calibration_date' => fake()->dateTimeBetween('-2 years', '+1 year'),
            'place_id' => Place::factory(),
        ];
    }
}
