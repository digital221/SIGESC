<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConsularCardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $citizens = \App\Models\Citizen::all();
        // Create cards for 80% of citizens (80 out of 100)
        foreach ($citizens->random(80) as $citizen) {
            \App\Models\ConsularCard::factory()->create([
                'citizen_id' => $citizen->id,
            ]);
        }
    }
}
