<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Impressum;
use App\Models\Instrument;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/** Sample data for development: php artisan migrate:fresh --seed */
class DatabaseSeeder extends Seeder
{
    /** Building => room number => [room name, places]. */
    private const array LOCATIONS = [
        'Haus A' => [
            'A 1.04' => ['Elektroniklabor', ['Regal 1', 'Regal 2', 'Messtisch links', 'Messtisch rechts']],
            'A 1.12' => ['Lötplatz', ['Arbeitsplatz 1', 'Arbeitsplatz 2', 'Schrank 1']],
            'A 2.11' => ['Optiklabor', ['Optischer Tisch', 'Schrank 2', 'Schrank 3']],
        ],
        'Haus B' => [
            'B 0.02' => ['Werkstatt', ['Werkbank', 'Messmittelschrank', 'Regal 1']],
            'B 1.17' => ['Chemielabor', ['Abzug 1', 'Abzug 2', 'Kühlschrank', 'Labortisch']],
            'B 1.19' => ['Wägeraum', ['Wägetisch 1', 'Wägetisch 2']],
        ],
        'Haus C' => [
            'C 0.05' => ['Werkstoffprüfung', ['Prüfplatz 1', 'Prüfplatz 2', 'Schrank 1']],
            'C 1.08' => ['Mikroskopie', ['Mikroskoptisch', 'REM-Raum', 'Schrank 2']],
        ],
        'Technikum' => [
            'T 0.01' => ['Halle', ['Prüfstand 1', 'Prüfstand 2', 'Pressenplatz']],
            'T 0.03' => ['Ofenraum', ['Ofenreihe links', 'Ofenreihe rechts']],
        ],
        'Reinraum' => [
            'R 1.01' => ['Beschichtung', ['Nassbank', 'Spincoater-Platz']],
            'R 1.02' => ['Schleuse', ['Regal 1', 'Ablage']],
        ],
        'Lager' => [
            'L 0.10' => ['Geräteausgabe', ['Fach 1', 'Fach 2', 'Fach 3']],
        ],
    ];

    /** Name, code, inventory number, photo in the images folder, room, place. */
    private const array INSTRUMENTS = [
        ['Function generator 20 MHz', 'AG-33220A', 'INV-20411', 'function-generator', 'A 1.04', 'Regal 1'],
        ['Function generator 80 MHz', 'AG-33250A', 'INV-20412', 'function-generator', 'A 1.04', 'Regal 1'],
        ['Oscilloscope 4-channel', 'DSO-X3024', 'INV-20502', 'oscilloscope', 'A 1.04', 'Messtisch rechts'],
        ['Oscilloscope 2-channel', 'DSO-X2012', 'INV-20503', 'oscilloscope', 'A 1.04', 'Messtisch links'],
        ['Digital multimeter 6½ digits', 'DMM-34461A', 'INV-20498', 'bench-multimeter', 'A 1.04', 'Messtisch links'],
        ['Digital multimeter 7½ digits', 'DMM-34470A', 'INV-20499', 'bench-multimeter', 'A 1.04', 'Messtisch rechts'],
        ['Analog ammeter', 'AM-0147', 'INV-10087', 'analog-ammeter', 'A 1.04', 'Regal 2'],
        ['Spectrum analyzer 3 GHz', 'SA-3032X', 'INV-20510', 'spectrum-analyzer', 'A 1.04', 'Messtisch rechts'],
        ['LCR meter', 'LCR-E4980', 'INV-20515', 'lcr-meter', 'A 1.04', 'Regal 2'],
        ['Data logger 20-channel', 'DL-34970', 'INV-20520', 'data-logger', 'A 1.04', 'Regal 1'],
        ['Power supply 30 V', 'PS-E3631', 'INV-20531', 'power-supply', 'A 1.04', 'Regal 2'],
        ['Power supply 60 V', 'PS-E3634', 'INV-20532', 'power-supply', 'A 1.12', 'Arbeitsplatz 1'],
        ['Soldering station 1', 'LS-0101', 'INV-20601', 'soldering-station', 'A 1.12', 'Arbeitsplatz 1'],
        ['Soldering station 2', 'LS-0102', 'INV-20602', 'soldering-station', 'A 1.12', 'Arbeitsplatz 2'],
        ['Handheld multimeter', 'HM-0087', 'INV-20610', 'handheld-multimeter', 'A 1.12', 'Arbeitsplatz 2'],
        ['Insulation tester', 'HM-1587', 'INV-20611', 'handheld-multimeter', 'A 1.12', 'Schrank 1'],
        ['Laser power meter', 'PM-100D', 'INV-40012', 'laser-power-meter', 'A 2.11', 'Optischer Tisch'],
        ['HeNe laser 632.8 nm', 'HNL-050', 'INV-40020', 'hene-laser', 'A 2.11', 'Optischer Tisch'],
        ['Fibre spectrometer UV-NIR', 'FS-2048', 'INV-40031', 'optical-spectrometer', 'A 2.11', 'Schrank 2'],
        ['Fibre spectrometer VIS', 'FS-1024', 'INV-40032', 'optical-spectrometer', 'A 2.11', 'Schrank 2'],
        ['Thermal camera', 'TC-E96', 'INV-40044', 'thermal-camera', 'A 2.11', 'Schrank 3'],
        ['Digital caliper 150 mm', 'MS-0150', 'INV-50101', 'caliper', 'B 0.02', 'Messmittelschrank'],
        ['Digital caliper 300 mm', 'MS-0300', 'INV-50102', 'caliper', 'B 0.02', 'Messmittelschrank'],
        ['Micrometer 0-25 mm', 'MM-0025', 'INV-50110', 'micrometer', 'B 0.02', 'Messmittelschrank'],
        ['Micrometer 25-50 mm', 'MM-0050', 'INV-50111', 'micrometer', 'B 0.02', 'Messmittelschrank'],
        ['Torque wrench 50 Nm', 'TW-0050', 'INV-50120', 'torque-wrench', 'B 0.02', 'Werkbank'],
        ['3D printer', 'FDM-MK4', 'INV-50200', 'printer-3d', 'B 0.02', 'Regal 1'],
        ['Digital ceramic hot plate', 'HP-550D', 'INV-30219', 'hot-plate', 'B 1.17', 'Abzug 1'],
        ['Magnetic stirrer with heating', 'HP-RCT5', 'INV-30220', 'hot-plate', 'B 1.17', 'Abzug 2'],
        ['Centrifuge 5424', 'CF-5424', 'INV-30177', 'centrifuge', 'B 1.17', 'Labortisch'],
        ['Centrifuge 5810, cooled', 'CF-5810R', 'INV-30178', 'centrifuge', 'B 1.17', 'Labortisch'],
        ['Density cup 100 ml', 'DC-0021', 'INV-30305', 'density-cup', 'B 1.17', 'Kühlschrank'],
        ['pH meter', 'PH-S220', 'INV-30310', 'ph-meter', 'B 1.17', 'Labortisch'],
        ['Vortex mixer', 'VX-0003', 'INV-30315', 'vortex-mixer', 'B 1.17', 'Labortisch'],
        ['Pipette set 2-1000 µl', 'PI-SET1', 'INV-30320', 'pipette-set', 'B 1.17', 'Abzug 2'],
        ['Rotary evaporator', 'RV-R300', 'INV-30330', 'rotary-evaporator', 'B 1.17', 'Abzug 1'],
        ['Water bath', 'WB-0014', 'INV-30335', 'water-bath', 'B 1.17', 'Abzug 2'],
        ['UV-Vis spectrophotometer', 'UV-1900', 'INV-30340', 'spectrophotometer', 'B 1.17', 'Labortisch'],
        ['Rotational viscometer', 'VM-DV2T', 'INV-30345', 'viscometer', 'B 1.17', 'Labortisch'],
        ['Analytical balance 0.1 mg', 'AB-XS204', 'INV-30401', 'analytical-balance', 'B 1.19', 'Wägetisch 1'],
        ['Micro balance 1 µg', 'AB-XPR6', 'INV-30402', 'analytical-balance', 'B 1.19', 'Wägetisch 2'],
        ['Tensile testing machine 100 kN', 'TT-Z100', 'INV-60010', 'tensile-tester', 'C 0.05', 'Prüfplatz 1'],
        ['Hardness tester Rockwell', 'HT-574R', 'INV-60021', 'hardness-tester', 'C 0.05', 'Prüfplatz 2'],
        ['Hardness tester Vickers', 'HT-HV30', 'INV-60022', 'hardness-tester', 'C 0.05', 'Prüfplatz 2'],
        ['Infrared thermometer', 'IR-0568', 'INV-60030', 'infrared-thermometer', 'C 0.05', 'Schrank 1'],
        ['Optical microscope', 'OM-BX53', 'INV-60101', 'microscope', 'C 1.08', 'Mikroskoptisch'],
        ['Inspection microscope', 'OM-DM4', 'INV-60102', 'microscope', 'C 1.08', 'Mikroskoptisch'],
        ['Scanning electron microscope', 'SEM-G500', 'INV-60110', 'electron-microscope', 'C 1.08', 'REM-Raum'],
        ['Hydraulic press 25 t', 'HY-0025', 'INV-70010', 'hydraulic-press', 'T 0.01', 'Pressenplatz'],
        ['Climate chamber', 'CC-0240', 'INV-70020', 'climate-chamber', 'T 0.01', 'Prüfstand 1'],
        ['Gas flow meter', 'FM-0150', 'INV-70031', 'flow-meter', 'T 0.01', 'Prüfstand 2'],
        ['Vacuum pump', 'VP-DUO6', 'INV-70040', 'vacuum-pump', 'T 0.01', 'Prüfstand 2'],
        ['Drying oven 1', 'DO-0115', 'INV-70101', 'drying-oven', 'T 0.03', 'Ofenreihe links'],
        ['Drying oven 2', 'DO-0116', 'INV-70102', 'drying-oven', 'T 0.03', 'Ofenreihe links'],
        ['Muffle furnace 1200 °C', 'MF-1200', 'INV-70110', 'muffle-furnace', 'T 0.03', 'Ofenreihe rechts'],
        ['Muffle furnace 1400 °C', 'MF-1400', 'INV-70111', 'muffle-furnace', 'T 0.03', 'Ofenreihe rechts'],
        ['Planetary ball mill', 'BM-PM100', 'INV-70120', 'ball-mill', 'T 0.03', 'Ofenreihe rechts'],
        ['Spin coater', 'SC-650', 'INV-80010', 'spin-coater', 'R 1.01', 'Spincoater-Platz'],
        ['Glovebox', 'GB-0001', 'INV-80020', 'glovebox', 'R 1.01', 'Nassbank'],
        ['Particle counter', 'PC-3016', 'INV-80030', 'particle-counter', 'R 1.02', 'Ablage'],
        ['Particle counter, spare', 'PC-3017', 'INV-80031', 'particle-counter', 'R 1.02', 'Regal 1'],
        ['Oscilloscope, loan unit', 'DSO-X1204', 'INV-20504', 'oscilloscope', 'L 0.10', 'Fach 1'],
        ['Thermal camera, loan unit', 'TC-E54', 'INV-40045', 'thermal-camera', 'L 0.10', 'Fach 2'],
        ['Handheld multimeter, loan unit', 'HM-0117', 'INV-20612', 'handheld-multimeter', 'L 0.10', 'Fach 3'],
    ];

    private const array COLLEAGUES = [
        ['Christina', 'Vogel', 'Research associate'],
        ['David', 'Schneider', 'Laboratory technician'],
        ['Elif', 'Yilmaz', 'Doctoral researcher'],
        ['Jonas', 'Hoffmann', 'Workshop manager'],
        ['Mariam', 'Rahman', 'Process engineer'],
        ['Tomasz', 'Nowak', 'Calibration officer'],
    ];

    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Anna', 'lname' => 'Weber', 'email' => 'admin@example.org', 'position' => 'Laboratory manager']);
        User::factory()->create(['name' => 'Michael', 'lname' => 'Braun', 'email' => 'user@example.org', 'position' => 'Test engineer']);

        foreach (self::COLLEAGUES as [$name, $lastName, $position]) {
            User::factory()->create([
                'name' => $name,
                'lname' => $lastName,
                'email' => strtolower($name).'@example.org',
                'position' => $position,
            ]);
        }

        $this->seedInstruments($this->seedLocations());

        Impressum::create(['id' => 1, 'page_data' => '<h2>Provider</h2><p>An admin can replace this text on the Imprint page.</p>']);
    }

    /** @return array<string, int> ids by "room number/place name" */
    private function seedLocations(): array
    {
        $places = [];

        foreach (self::LOCATIONS as $buildingName => $rooms) {
            $building = Building::create(['name' => $buildingName]);

            foreach ($rooms as $number => [$roomName, $placeNames]) {
                $room = $building->rooms()->create(['name' => "{$number} {$roomName}"]);

                foreach ($placeNames as $placeName) {
                    $places["{$number}/{$placeName}"] = $room->places()->create(['name' => $placeName])->id;
                }
            }
        }

        return $places;
    }

    /** @param array<string, int> $places */
    private function seedInstruments(array $places): void
    {
        $photos = public_path(Instrument::PHOTO_DIRECTORY);
        File::ensureDirectoryExists($photos);

        foreach (self::INSTRUMENTS as $i => [$name, $code, $inventoryNumber, $image, $room, $place]) {
            // A copy for each instrument, because deleting one deletes its photo.
            $photo = 'demo-'.strtolower($code).'.svg';
            File::copy(__DIR__."/images/{$image}.svg", "{$photos}/{$photo}");

            // Spread over the past months, the same way every time.
            Instrument::forceCreate([
                'name' => $name,
                'code' => $code,
                'inventory_number' => $inventoryNumber,
                'digital_resource' => 'https://www.example.org/manuals/'.strtolower($code),
                'calibration_date' => now()->subDays(($i * $i * 11 + 17) % 430)->toDateString(),
                'place_id' => $places["{$room}/{$place}"],
                'image' => $photo,
                'created_at' => now()->subDays(($i * 37 % 64) * 9)->subHour(),
                'updated_at' => now()->subHours(($i * 23 % 64) * 7 + 1),
            ]);
        }
    }
}
