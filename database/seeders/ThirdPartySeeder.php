<?php

namespace Database\Seeders;

use App\Models\ThirdParty;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ThirdPartySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['Home Credit', 'Samsung Finance', 'Shopeepay', 'Skyro'];

        foreach ($names as $name) {
            ThirdParty::factory()->create([
                'name' => $name,
            ]);
        }
    }
}
