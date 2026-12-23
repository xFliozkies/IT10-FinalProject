<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        Club::firstOrCreate(['name' => 'Campus Gaming Club'], [
            'category' => 'Recreation',
            'is_active' => true,
            'description' => 'Organizes game nights and friendly campus tournaments.',
        ]);
    }
}
