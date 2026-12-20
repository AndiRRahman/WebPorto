<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Skill::create([
            'name' => 'PHP',
            'percentage' => 90,
            'icon' => '<path d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>',
        ]);

        \App\Models\Skill::create([
            'name' => 'Laravel',
            'percentage' => 85,
            'icon' => '<path d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>',
        ]);
        
        \App\Models\Skill::create([
            'name' => 'MySQL',
            'percentage' => 80,
            'icon' => '<path d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>',
        ]);
    }
}
