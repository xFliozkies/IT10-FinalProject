<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ClubSeeder::class);

        Club::where('name', 'Campus Gaming Club')->firstOrFail()->events()->firstOrCreate(
            ['name' => 'Campus Game Night'],
            ['venue' => 'Student Center', 'starts_at' => now()->addWeek()->setTime(16, 0), 'capacity' => 30],
        );
    }
}
