<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Impressum;
use App\Models\Instrument;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Sample data for development: php artisan migrate --seed */
class DatabaseSeeder extends Seeder
{
    private const array LOCATIONS = [
        'Haus A' => [
            'A 1.04 Elektroniklabor' => ['Regal 1', 'Regal 2', 'Messtisch links', 'Messtisch rechts'],
            'A 2.11 Optiklabor' => ['Schrank 3', 'Optischer Tisch'],
        ],
        'Haus B' => [
            'B 0.02 Werkstatt' => ['Werkbank', 'Schrank 1'],
            'B 1.17 Chemielabor' => ['Abzug 1', 'Abzug 2', 'Kühlschrank'],
        ],
        'Technikum' => [
            'T 0.01 Halle' => ['Prüfstand 1', 'Prüfstand 2'],
        ],
    ];

    private const array INSTRUMENTS = [
        ['Function generator', 'AG-33220A', 'INV-20411', 'Regal 1', '2024-10-31'],
        ['Analog ammeter', 'AM-0147', 'INV-10087', 'Regal 2', '2023-10-12'],
        ['Digital ceramic hot plate', 'HP-550D', 'INV-30219', 'Abzug 1', '2026-02-14'],
        ['Centrifuge 5424', 'CF-5424', 'INV-30177', 'Abzug 2', '2025-06-02'],
        ['Density cup', 'DC-0021', 'INV-30305', 'Kühlschrank', '2025-11-20'],
        ['Digital multimeter', 'DMM-34461A', 'INV-20498', 'Messtisch links', '2026-09-01'],
        ['Oscilloscope 4-channel', 'DSO-X3024', 'INV-20502', 'Messtisch rechts', '2026-07-19'],
        ['Laser power meter', 'PM-100D', 'INV-40012', 'Optischer Tisch', '2025-03-08'],
    ];

    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Anna', 'lname' => 'Weber', 'email' => 'admin@example.org']);
        User::factory()->create(['name' => 'Michael', 'lname' => 'Braun', 'email' => 'user@example.org']);

        $places = [];

        foreach (self::LOCATIONS as $buildingName => $rooms) {
            $building = Building::create(['name' => $buildingName]);

            foreach ($rooms as $roomName => $placeNames) {
                $room = $building->rooms()->create(['name' => $roomName]);

                foreach ($placeNames as $placeName) {
                    $places[$placeName] = $room->places()->create(['name' => $placeName]);
                }
            }
        }

        foreach (self::INSTRUMENTS as [$name, $code, $inventoryNumber, $place, $calibrated]) {
            Instrument::create([
                'name' => $name,
                'code' => $code,
                'inventory_number' => $inventoryNumber,
                'digital_resource' => 'https://www.example.org/manuals/'.strtolower($code),
                'calibration_date' => $calibrated,
                'place_id' => $places[$place]->id,
            ]);
        }

        Impressum::create(['id' => 1, 'page_data' => '<h2>Provider</h2><p>Add the legal notice under Settings.</p>']);
    }
}
