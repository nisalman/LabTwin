<?php

namespace Tests\Feature;

use App\Models\Instrument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_sample_instrument_has_a_photo_and_a_barcode(): void
    {
        $public = storage_path('framework/testing/seeder');
        File::deleteDirectory($public);
        $this->app->usePublicPath($public);

        try {
            $this->seed();

            $this->assertGreaterThan(60, Instrument::count());

            foreach (Instrument::all() as $instrument) {
                $this->assertFileExists(public_path(Instrument::PHOTO_DIRECTORY."/{$instrument->image}"));
                $this->assertNotNull($instrument->barcodeSvg(), $instrument->code);
            }
        } finally {
            File::deleteDirectory($public);
        }
    }
}
