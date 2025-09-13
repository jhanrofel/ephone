<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['Head Office', 'SM North Edsa', 'SM Sta. Mesa', 'SM Megamall', 'GH Bridgeway', 'Market Market'];

        foreach ($names as $name) {
            Branch::factory()->create([
                'company_id' => 1,
                'name' => $name,
            ]);
        }
    }
}
