<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;

class RoomController extends Controller
{
    public function store(RoomRequest $request): RedirectResponse
    {
        $room = Room::create($request->validated());
        $this->toast("{$room->name} added.");

        return to_route('locations');
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());
        $this->toast('Changes saved.');

        return to_route('locations');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->places()->exists()) {
            $this->toast("{$room->name} still has places. Move or delete them first.", 'error');

            return to_route('locations');
        }

        $room->delete();
        $this->toast("{$room->name} deleted.");

        return to_route('locations');
    }
}
