<?php

namespace Database\Seeders;

use App\Models\CcTerm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CcTermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ccTerms = [
            ['name' => 'QR'],
            ['name' => 'Outright'],
            ['name' => 'Straight'],
            ['name' => '3 Months'],
            ['name' => '6 Months'],
            ['name' => '9 Months'],
            ['name' => '12 Months'],
            ['name' => '24 Months'],
        ];

        foreach ($ccTerms as $ccTerm) {
            CcTerm::factory()->create($ccTerm);
        }
    }
}
