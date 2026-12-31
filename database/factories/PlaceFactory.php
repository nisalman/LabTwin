<?php

namespace Database\Factories;

use App\Models\Place;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Place> */
class PlaceFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'name' => 'Shelf '.fake()->unique()->numerify('###'),
            'room_id' => Room::factory(),
        ];
    }
}
