<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Instrument;
use App\Models\Place;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class InstrumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_only_see_what_they_search_for(): void
    {
        $this->instrument(['name' => 'Ammeter']);

        $this->get('/instruments')->assertInertia(fn (Assert $view) => $view->where('instruments', null));
        $this->get('/instruments?q=amm')->assertInertia(fn (Assert $view) => $view
            ->component('instruments/Index')
            ->has('instruments.data', 1)
            ->where('instruments.data.0.name', 'Ammeter'));
    }

    public function test_search_covers_every_field_and_the_location(): void
    {
        $building = Building::factory()->create(['name' => 'Technikum']);
        $room = Room::factory()->for($building)->create(['name' => 'T 0.01 Halle']);
        $place = Place::factory()->for($room)->create(['name' => 'Regal 7']);
        $attributes = ['name' => 'Oscilloscope', 'code' => 'DSO-1', 'inventory_number' => 'INV-77', 'place_id' => $place->id];
        $this->instrument($attributes);
        $this->instrument(['name' => 'Second scope', 'code' => 'DSO-2', 'place_id' => $place->id]);
        $this->instrument(['name' => 'Unrelated', 'code' => 'ZZZ', 'inventory_number' => 'YYY']);

        foreach (['oscillo' => 1, 'DSO' => 2, 'INV-77' => 1, 'regal 7' => 2, 'Halle' => 2, 'technikum' => 2, 'no such thing' => 0] as $term => $count) {
            $this->get('/instruments?'.http_build_query(['q' => $term]))
                ->assertInertia(fn (Assert $view) => $view->has('instruments.data', $count));
        }
    }

    public function test_scanning_an_exact_code_opens_the_instrument(): void
    {
        $instrument = $this->instrument(['code' => 'AM-0147']);

        $this->get('/instruments?q=AM-0147&open=1')->assertRedirect("/instruments/{$instrument->id}");
        $this->get('/instruments?q=AM-0147')->assertOk();
        $this->get('/instruments?q=AM-01&open=1')->assertOk();

        // Two instruments with the same code: let the person choose.
        $this->instrument(['code' => 'AM-0147']);
        $this->get('/instruments?q=AM-0147&open=1')->assertInertia(fn (Assert $view) => $view->has('instruments.data', 2));
    }

    public function test_adding_editing_and_deleting(): void
    {
        $this->actingAsMember();
        $data = [
            'name' => 'Hot plate', 'code' => 'HP-1', 'inventory_number' => 'INV-1', 'digital_resource' => 'manual.pdf',
            'calibration_date' => '2024-05-06', 'place_id' => Place::factory()->create()->id,
        ];

        $this->post('/instruments', $data)->assertInertiaFlash('toast.message', 'Hot plate added.');
        $instrument = Instrument::sole();
        $this->assertSame('2024-05-06', $instrument->calibration_date->toDateString());

        $this->get("/instruments/{$instrument->id}/edit")->assertOk();
        $this->put("/instruments/{$instrument->id}", ['name' => 'Ceramic hot plate'] + $data)
            ->assertRedirect("/instruments/{$instrument->id}");
        $this->assertSame('Ceramic hot plate', $instrument->fresh()->name);

        $this->delete("/instruments/{$instrument->id}")->assertRedirect('/instruments');
        $this->assertModelMissing($instrument);
    }

    public function test_required_fields_and_only_images(): void
    {
        $this->actingAsMember();

        $this->post('/instruments', ['photo' => UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;')])
            ->assertSessionHasErrors(['name', 'code', 'inventory_number', 'digital_resource', 'calibration_date', 'place_id', 'photo']);

        $this->assertSame(0, Instrument::count());
    }

    public function test_replacing_and_deleting_removes_the_photo_file(): void
    {
        $this->actingAsMember();
        $instrument = $this->instrument();
        $data = $instrument->only(['name', 'code', 'inventory_number', 'digital_resource', 'place_id']) + ['calibration_date' => '2024-01-01'];
        $path = fn () => public_path(Instrument::PHOTO_DIRECTORY.'/'.$instrument->fresh()->image);

        $this->put("/instruments/{$instrument->id}", $data + ['photo' => UploadedFile::fake()->image('a.jpg')]);
        $first = $path();
        $this->assertFileExists($first);

        $this->put("/instruments/{$instrument->id}", $data + ['photo' => UploadedFile::fake()->image('b.png')]);
        $second = $path();
        $this->assertFileDoesNotExist($first);
        $this->assertFileExists($second);

        $this->delete("/instruments/{$instrument->id}");
        $this->assertFileDoesNotExist($second);
    }

    public function test_deleting_keeps_the_shared_placeholder(): void
    {
        $this->actingAsMember();
        $placeholders = File::glob(public_path(Instrument::PHOTO_DIRECTORY.'/default.*'));

        $this->delete('/instruments/'.$this->instrument(['image' => 'default.png'])->id);

        $this->assertSame($placeholders, File::glob(public_path(Instrument::PHOTO_DIRECTORY.'/default.*')));
    }

    public function test_anyone_can_move_an_instrument(): void
    {
        $instrument = $this->instrument();
        $target = Place::factory()->create(['name' => 'Regal 2']);

        $this->put("/instruments/{$instrument->id}/location", ['place_id' => 999])->assertSessionHasErrors('place_id');
        $this->put("/instruments/{$instrument->id}/location", ['place_id' => $target->id, 'name' => 'Renamed'])
            ->assertRedirect("/instruments/{$instrument->id}")
            ->assertInertiaFlash('toast.message', 'Moved to Regal 2.');

        $this->assertSame($target->id, $instrument->fresh()->place_id);
        $this->assertSame($instrument->name, $instrument->fresh()->name);
    }

    public function test_labels_are_limited_to_a_sensible_number(): void
    {
        $instrument = $this->instrument(['code' => 'AM-0147']);

        foreach (['3' => 3, '100000' => 200, '0' => 1, 'x' => 1] as $asked => $printed) {
            $this->get("/instruments/{$instrument->id}/labels?count={$asked}")
                ->assertInertia(fn (Assert $view) => $view->where('count', $printed)->has('barcode'));
        }
    }

    public function test_codes_a_barcode_cannot_show(): void
    {
        $this->assertNull($this->instrument(['code' => 'Prüfstand_1'])->barcodeSvg());
        $this->assertStringContainsString('viewBox', $this->instrument(['code' => 'AM-0147'])->barcodeSvg());
    }
}
