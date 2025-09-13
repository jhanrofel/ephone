<?php

namespace Database\Seeders;

use App\Models\ModeOfPayment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModeOfPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['Cash', 'Credit Card', 'Account Receivable', 'Third Party','Trade In'];

        foreach ($names as $name) {
            ModeOfPayment::factory()->create([
                'name' => $name,
            ]);
        }
    }
}
