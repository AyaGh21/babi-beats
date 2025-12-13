<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlbumsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('albums')->insert([
            ['artist_id' => 1, 'title' => 'Parachutes', 'release_date' => '2000-07-10', 'created_at' => now(), 'updated_at' => now()],
            ['artist_id' => 2, 'title' => '21', 'release_date' => '2011-01-24', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
