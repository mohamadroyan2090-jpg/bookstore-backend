<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('genres')->insert([
            ['name' => 'Adventure', 'description' => 'Perjalanan seru melintasi dunia baru.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Comedy', 'description' => 'Cerita penuh tawa dan aksi jenaka.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Fantasy', 'description' => 'Dunia ajaib dengan naga dan sihir.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sci-Fi', 'description' => 'Teknologi masa depan dan alien luar angkasa.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Family', 'description' => 'Kisah hangat yang cocok untuk segala usia.', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
