<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CompanySeeder::class);
        $this->call(BranchSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(ModeOfPaymentSeeder::class);
        $this->call(ModelFileSeeder::class);
        $this->call(ItemSeeder::class);
        $this->call(CcBankSeeder::class);
        $this->call(CcTerminalSeeder::class);
        $this->call(CcTermSeeder::class);
        $this->call(CcBankRateSeeder::class);
        $this->call(ThirdPartySeeder::class);
        $this->call(TpRateSeeder::class);
        $this->call(ColorSeeder::class);
        $this->call(CustomerSeeder::class);
    }
}
