<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ListeningHistoryTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('listening_history')->insert([
            ['user_id' => 1, 'track_id' => 1, 'played_at' => now()],
            ['user_id' => 1, 'track_id' => 3, 'played_at' => now()],
            ['user_id' => 2, 'track_id' => 2, 'played_at' => now()],
        ]);
    }
}
