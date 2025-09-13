<?php

namespace Database\Seeders;

use App\Models\CcBank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CcBankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ccBanks = [
            ['name' => 'BDO'],
            ['name' => 'BPI'],
        ];

        foreach ($ccBanks as $ccBank) {
            CcBank::factory()->create($ccBank);
        }
    }
}
