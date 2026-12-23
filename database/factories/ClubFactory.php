<?php

namespace Database\Factories;

use App\Models\Club;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Club> */
class ClubFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company().' Club',
            'category' => 'Academic',
            'founded_on' => '2024-08-01',
            'is_active' => true,
        ];
    }
}
