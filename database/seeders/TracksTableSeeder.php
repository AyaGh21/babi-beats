<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TracksTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tracks')->insert([
            ['album_id' => 1, 'title' => 'Yellow', 'duration' => 270, 'created_at' => now(), 'updated_at' => now()],
            ['album_id' => 1, 'title' => 'Shiver', 'duration' => 240, 'created_at' => now(), 'updated_at' => now()],
            ['album_id' => 2, 'title' => 'Rolling in the Deep', 'duration' => 228, 'created_at' => now(), 'updated_at' => now()],
            ['album_id' => 2, 'title' => 'Someone Like You', 'duration' => 285, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
