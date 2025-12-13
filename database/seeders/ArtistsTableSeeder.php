<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArtistsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('artists')->insert([
            ['name' => 'Coldplay', 'bio' => 'British rock band', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Adele', 'bio' => 'English singer-songwriter', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
