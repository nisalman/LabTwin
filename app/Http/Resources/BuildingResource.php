<?php

namespace App\Http\Resources;

use App\Models\Building;
use App\Models\Place;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A building with its rooms and, when loaded, their places.
 *
 * @mixin Building
 */
class BuildingResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'rooms' => $this->rooms->map(fn (Room $room) => [
                'id' => $room->id,
                'name' => $room->name,
                'instruments_count' => $room->getAttributes()['instruments_count'] ?? null,
                'places' => $room->relationLoaded('places') ? $room->places->map(fn (Place $place) => [
                    'id' => $place->id,
                    'name' => $place->name,
                    'instruments_count' => $place->getAttributes()['instruments_count'] ?? null,
                ])->values() : [],
            ])->values(),
        ];
    }
}
