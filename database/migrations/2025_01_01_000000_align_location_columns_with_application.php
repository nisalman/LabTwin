<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The application reads rooms.building_id, instruments.place_id and
 * instruments.image, but no earlier migration creates them, so a fresh
 * install cannot run. Each column is only added when it is missing, which
 * makes this a no-op on databases that were adjusted by hand.
 */
return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('rooms', 'building_id')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->unsignedBigInteger('building_id')->nullable()->index();
            });
        }

        if (! Schema::hasColumn('instruments', 'place_id')) {
            Schema::table('instruments', function (Blueprint $table) {
                $table->unsignedBigInteger('place_id')->nullable()->index();
            });

            // Superseded by place_id. It is NOT NULL without a default, so
            // leaving it in place would make every insert fail.
            if (Schema::hasColumn('instruments', 'room_id') && ! DB::table('instruments')->exists()) {
                Schema::table('instruments', function (Blueprint $table) {
                    $table->dropColumn('room_id');
                });
            }
        }

        if (! Schema::hasColumn('instruments', 'image')) {
            Schema::table('instruments', function (Blueprint $table) {
                $table->string('image')->default('no-image.png');
            });
        }
    }

    public function down()
    {
        // Intentionally empty: we cannot tell whether this migration or a
        // manual change added the columns, and dropping them loses data.
    }
};
