<?php

namespace Database\Seeders;

use App\Models\ModelFile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModelFileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modelFiles = [
            ['description' => 'Vivo-V50 LITE 5G 8GB(256GB)BLK-ES', 'unit_cost' => 999, 'price' => 800],
            ['description' => 'Vivo-V50 12GB(256GB)PURPLE-ES', 'unit_cost' => 1999, 'price' => 2000],
            ['description' => 'Vivo-Y19s 4GB(128GB)BLK-ES', 'unit_cost' => 2999, 'price' => 3000],
            ['description' => 'Vivo-Y04 4GB(64GB)VIOLET-ES', 'unit_cost' => 3999, 'price' => 4000],
            ['description' => 'Vivo-Y04 4GB(64GB)GRN-ES', 'unit_cost' => 4999, 'price' => 5000],
            ['description' => 'Vivo-Y04 4GB(64GB)GOLD-ES', 'unit_cost' => 5999, 'price' => 6000],
            ['description' => 'DJI-Avata 2 Propellers', 'unit_cost' => 6999, 'price' => 7000],
            ['description' => 'DJI-SDR Transmission Receiver', 'unit_cost' => 7999, 'price' => 8000],
            ['description' => 'DJI-Neo Two-Way Charging Hub', 'unit_cost' => 8999, 'price' => 9000],
            ['description' => 'DJI-240W Power Adapter(EU)', 'unit_cost' => 9999, 'price' => 10000],
            ['description' => 'DJI Osmo 360 Display Box', 'unit_cost' => 100, 'price' => 200],
            ['description' => 'DJI Anti-Theft Device Kit', 'unit_cost' => 150, 'price' => 250],
            ['description' => 'DJI Osmo Series Two-In-One Tabletop With Anti-Theft Device', 'unit_cost' => 120, 'price' => 500],
        ];

        foreach ($modelFiles as $modelFile) {
            ModelFile::factory()->create($modelFile);
        }
    }
}
