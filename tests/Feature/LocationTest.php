<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Place;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_building_room_and_place_can_be_added_and_renamed(): void
    {
        $this->actingAsMember();

        $this->post('/buildings', ['name' => 'Haus C'])->assertRedirect('/locations');
        $building = Building::sole();
        $this->post('/rooms', ['name' => 'C 1.01', 'building_id' => $building->id]);
        $this->post('/places', ['name' => 'Regal 1', 'room_id' => Room::sole()->id]);
        $this->put("/buildings/{$building->id}", ['name' => 'Haus D']);

        $this->get('/locations')->assertInertia(fn (Assert $view) => $view
            ->where('buildings.0.name', 'Haus D')
            ->where('buildings.0.rooms.0.name', 'C 1.01')
            ->where('buildings.0.rooms.0.places.0.name', 'Regal 1')
            ->where('buildings.0.rooms.0.places.0.instruments_count', 0));
    }

    public function test_a_room_needs_a_building_and_a_name(): void
    {
        $this->actingAsMember();

        $this->post('/rooms', ['building_id' => 999])->assertSessionHasErrors(['name', 'building_id']);
        $this->post('/places', ['room_id' => 999])->assertSessionHasErrors(['name', 'room_id']);
    }

    public function test_locations_in_use_cannot_be_deleted(): void
    {
        $this->actingAsMember();
        $place = $this->instrument()->place;

        foreach (["/buildings/{$place->room->building_id}", "/rooms/{$place->room_id}", "/places/{$place->id}"] as $url) {
            $this->delete($url)->assertInertiaFlash('toast.kind', 'error');
        }

        $this->assertSame([1, 1, 1], [Building::count(), Room::count(), Place::count()]);
    }

    /** The old version deleted the room that happened to have the place's id. */
    public function test_deleting_an_empty_place_leaves_rooms_alone(): void
    {
        $this->actingAsMember();
        $place = Place::factory()->create();

        $this->delete("/places/{$place->id}")->assertInertiaFlash('toast.kind', 'success');

        $this->assertModelMissing($place);
        $this->assertSame(1, Room::count());
    }
}
