<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlaylistTracksTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('playlist_tracks')->insert([
            ['playlist_id' => 1, 'track_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['playlist_id' => 1, 'track_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['playlist_id' => 2, 'track_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['playlist_id' => 2, 'track_id' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
