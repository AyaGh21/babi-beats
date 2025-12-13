<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FavoritesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('favorites')->insert([
            ['user_id' => 1, 'track_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 1, 'track_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 2, 'track_id' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
