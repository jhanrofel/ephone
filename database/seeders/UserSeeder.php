<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'company_id' => 1,
            'branch_id' => 1,
            'name' => 'Administrator',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        $branchNames = [
            2 => 'SM North Edsa',
            3 => 'SM Sta. Mesa',
            4 => 'SM Megamall',
            5 => 'GH Bridgeway',
            6 => 'Market Market'];

        foreach ($branchNames as $key => $name) {
            User::factory()->count(3)->create([
                'company_id' => 1,
                'branch_id' => $key,
                'role' => 'branch_staff',
            ]);
        }
    }
}
