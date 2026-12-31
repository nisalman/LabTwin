<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Property extends Model
{
    /** @return BelongsToMany<Instrument, $this> */
    public function instruments(): BelongsToMany
    {
        return $this->belongsToMany(Instrument::class, 'instrument_properties');
    }
}
