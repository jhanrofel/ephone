<?php

namespace Database\Seeders;

use App\Models\TpRate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TpRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tpRates = [
            ['third_party_id' => 1, 'cc_term_id' => 2, 'rate' => 3.00, 'cwt' => 0.00, 'active' => 1],
            ['third_party_id' => 2, 'cc_term_id' => 2, 'rate' => 3.00, 'cwt' => 0.00, 'active' => 1],
            ['third_party_id' => 3, 'cc_term_id' => 2, 'rate' => 1.50, 'cwt' => 0.44, 'active' => 1],
            ['third_party_id' => 4, 'cc_term_id' => 2, 'rate' => 0.00, 'cwt' => 0.00, 'active' => 1],
        ];

        foreach ($tpRates as $tpRate) {
            TpRate::factory()->create($tpRate);
        }
    }
}
