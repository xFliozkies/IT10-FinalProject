<?php

namespace Database\Factories;

use App\Models\Club;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'club_id' => Club::factory(),
            'name' => fake()->words(3, true),
            'venue' => 'Student Center',
            'starts_at' => now()->addWeek(),
            'capacity' => 30,
        ];
    }
}
