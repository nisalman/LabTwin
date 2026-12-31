<?php

namespace App\Models;

use Database\Factories\InstrumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Milon\Barcode\Facades\DNS1DFacade as DNS1D;

/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $inventory_number
 * @property string $digital_resource
 * @property Carbon|null $calibration_date
 * @property int|null $place_id
 * @property string $image
 * @property Carbon|null $updated_at
 * @property-read Place|null $place
 */
#[Fillable(['name', 'code', 'inventory_number', 'digital_resource', 'calibration_date', 'place_id', 'image'])]
class Instrument extends Model
{
    /** @use HasFactory<InstrumentFactory> */
    use HasFactory;

    public const string PHOTO_DIRECTORY = 'uploads/instruments';

    protected $attributes = [
        'image' => 'default.png',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'calibration_date' => 'date',
        ];
    }

    /** @return BelongsTo<Place, $this> */
    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    /** @return BelongsToMany<Property, $this> */
    public function properties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class, 'instrument_properties');
    }

    /** @return BelongsToMany<Relate, $this> */
    public function relates(): BelongsToMany
    {
        return $this->belongsToMany(Relate::class, 'instrument_relates');
    }

    /**
     * Match name, code, inventory number, or any part of the location.
     *
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function search(Builder $query, string $term): void
    {
        if ($term === '') {
            return;
        }

        $like = "%{$term}%";

        $query->where(fn (Builder $query) => $query
            ->whereAny(['name', 'code', 'inventory_number'], 'like', $like)
            ->orWhereHas('place', fn (Builder $place) => $place
                ->where('name', 'like', $like)
                ->orWhereHas('room', fn (Builder $room) => $room
                    ->where('name', 'like', $like)
                    ->orWhereHas('building', fn (Builder $building) => $building->where('name', 'like', $like)))));
    }

    /**
     * Code 39 barcode as SVG markup, or null when the code contains
     * characters that Code 39 cannot encode.
     */
    public function barcodeSvg(): ?string
    {
        if (! preg_match('/^[0-9A-Z \-.$\/+%]+$/i', $this->code)) {
            return null;
        }

        $svg = DNS1D::getBarcodeSVG($this->code, 'C39', 1.2, 48, 'black', false, true);

        // Without a viewBox the bars are cropped instead of scaled.
        return preg_replace(
            '/<svg width="([\d.]+)" height="([\d.]+)"/',
            '<svg viewBox="0 0 $1 $2" width="$1" height="$2"',
            $svg,
            1,
        );
    }
}
