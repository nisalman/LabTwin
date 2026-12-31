<?php

namespace App\Http\Resources;

use App\Models\Instrument;
use App\Support\Photo;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Instrument */
class InstrumentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'inventory_number' => $this->inventory_number,
            'digital_resource' => $this->digital_resource,
            'calibration_date' => $this->calibration_date?->toDateString(),
            'photo' => Photo::url(Instrument::PHOTO_DIRECTORY, $this->image),
            'updated_at' => $this->updated_at?->toAtomString(),
            'location' => $this->whenLoaded('place', fn () => $this->place ? [
                'place' => ['id' => $this->place->id, 'name' => $this->place->name],
                'room' => $this->place->room?->only(['id', 'name']),
                'building' => $this->place->room?->building?->only(['id', 'name']),
            ] : null),
        ];
    }
}
