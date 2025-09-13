<?php

namespace Database\Seeders;

use App\Models\CcTerminal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CcTerminalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ccTerminals = [
            ['name' => 'Global Pay'],
            ['name' => 'Tangent'],
            ['name' => 'Stand Alone'],
        ];

        foreach ($ccTerminals as $ccTerminal) {
            CcTerminal::factory()->create($ccTerminal);
        }
    }
}
