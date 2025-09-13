<?php

namespace Database\Seeders;

use App\Models\CcBankRate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CcBankRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ccBankRates = [
            ['cc_bank_id' => 1, 'cc_term_id' => 1, 'rate' => 0, 'cwt' => 0, 'active' => 0],
            ['cc_bank_id' => 1, 'cc_term_id' => 2, 'rate' => 2.30, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 1, 'cc_term_id' => 3, 'rate' => 2.30, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 1, 'cc_term_id' => 4, 'rate' => 2.50, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 1, 'cc_term_id' => 5, 'rate' => 5.50, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 1, 'cc_term_id' => 6, 'rate' => 0, 'cwt' => 0, 'active' => 0],
            ['cc_bank_id' => 1, 'cc_term_id' => 7, 'rate' => 9.5, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 1, 'cc_term_id' => 8, 'rate' => 20, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 2, 'cc_term_id' => 1, 'rate' => 0, 'cwt' => 0, 'active' => 0],
            ['cc_bank_id' => 2, 'cc_term_id' => 2, 'rate' => 0, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 2, 'cc_term_id' => 3, 'rate' => 3, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 2, 'cc_term_id' => 4, 'rate' => 3, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 2, 'cc_term_id' => 5, 'rate' => 5, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 2, 'cc_term_id' => 6, 'rate' => 0, 'cwt' => 0, 'active' => 0],
            ['cc_bank_id' => 2, 'cc_term_id' => 7, 'rate' => 10, 'cwt' => 0.5, 'active' => 1],
            ['cc_bank_id' => 2, 'cc_term_id' => 8, 'rate' => 18, 'cwt' => 0.5, 'active' => 1],
        ];

        foreach ($ccBankRates as $ccBankRate) {
            CcBankRate::factory()->create($ccBankRate);
        }
    }
}
