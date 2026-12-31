<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * The imprint is a single row with id 1.
 *
 * @property int $id
 * @property string $page_data
 */
#[Fillable(['id', 'page_data'])]
class Impressum extends Model
{
    public static function html(): string
    {
        return (string) static::query()->find(1)?->page_data;
    }
}
