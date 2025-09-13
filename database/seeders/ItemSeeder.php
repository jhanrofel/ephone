<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $items = [
            ['model_file_id' => 1, 'code' => '863640073711995', 'cost' => 999],
            ['model_file_id' => 1, 'code' => '863640073711996', 'cost' => 999],
            ['model_file_id' => 1, 'code' => '863640073711997', 'cost' => 1099],
            ['model_file_id' => 2, 'code' => '861154075435357', 'cost' => 1999],
            ['model_file_id' => 2, 'code' => '861154075435358', 'cost' => 1999],
            ['model_file_id' => 3, 'code' => '865351077302389', 'cost' => 2999],
            ['model_file_id' => 3, 'code' => '865351077302380', 'cost' => 2999],
            ['model_file_id' => 4, 'code' => '866254088122664', 'cost' => 3999],
            ['model_file_id' => 5, 'code' => '866254088051889', 'cost' => 4999],
            ['model_file_id' => 6, 'code' => '866254087167728', 'cost' => 5999],
            ['model_file_id' => 7, 'code' => '8DVBM3C00200BJ', 'cost' => 6999],
            ['model_file_id' => 8, 'code' => '7GZDM9S0051JWU', 'cost' => 7999],
            ['model_file_id' => 9, 'code' => '8RVNN3700114K3', 'cost' => 8999],
            ['model_file_id' => 10, 'code' => '87NLN38J0100UT', 'cost' => 9999],
            ['model_file_id' => 11, 'code' => 'DJI-Osmo 360 Display Box', 'cost' => 100],
            ['model_file_id' => 12, 'code' => 'DJI-Anti-Theft Device Kit', 'cost' => 150],
            ['model_file_id' => 13, 'code' => 'DJI-Osmo Series 2in1 Tabletop W. Anti-Theft Device', 'cost' => 200],
        ];

        foreach ($items as $item) {
            Item::factory()->create($item);
        }
    }
}
