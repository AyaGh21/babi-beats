<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlaylistsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('playlists')->insert([
            ['user_id' => 1, 'title' => 'Chill Hits', 'description' => 'Relaxing songs', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 2, 'title' => 'Workout Mix', 'description' => 'Energetic songs', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
