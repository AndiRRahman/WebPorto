<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExperientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sch = \App\Models\Experient::create([
            'title' => 'Schedule AI',
            'description' => 'ScheduleAI bukan sekadar alat manajemen waktu. Ini adalah sistem dokumentasi cerdas yang menggabungkan Google Gemini untuk optimasi jadwal secara otomatis.',
            'img' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&q=80',
            'weblink' => '#',
        ]);
        $sch->tags()->createMany([
            ['name_tag' => 'LARAVEL'],
            ['name_tag' => 'GOOGLE GEMINI'],
            ['name_tag' => 'MYSQL'],
            ['name_tag' => '+2'],
        ]);

        $fikom = \App\Models\Experient::create([
            'title' => 'Fikom Risearch App',
            'description' => 'Research and Publication Data Collection Platform for Lecturers at the Faculty of Computer Science, Muslim University of Indonesia. Focused on data integrity and academic tracking.',
            'img' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&q=80',
            'weblink' => '#',
        ]);
        $fikom->tags()->createMany([
            ['name_tag' => 'LARAVEL'],
            ['name_tag' => 'MYSQL'],
            ['name_tag' => 'ALPINEJS'],
            ['name_tag' => '+1'],
        ]);

        $leang = \App\Models\Experient::create([
            'title' => 'Catalog Wisata Leang-Leang',
            'description' => 'System Catalog Objek dan Wilayah Pariwisata Leang leang maros dan menyediakan qr-code untuk mengetahui detail dari setiap objek wisata tersebut.',
            'img' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80',
            'weblink' => '#',
        ]);
        $leang->tags()->createMany([
            ['name_tag' => 'LARAVEL'],
            ['name_tag' => 'MYSQL'],
            ['name_tag' => 'ALPINEJS'],
            ['name_tag' => '+1'],
        ]);
    }
}
