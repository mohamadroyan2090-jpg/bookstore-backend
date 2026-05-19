<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('authors')->insert([
            ['name' => 'Andrew Adamson', 'photo' => 'adamson.jpg', 'bio' => 'Sutradara di balik kesuksesan Shrek.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dean DeBlois', 'photo' => 'deblois.jpg', 'bio' => 'Otak jenius dari trilogi How to Train Your Dragon.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Jennifer Yuh Nelson', 'photo' => 'nelson.jpg', 'bio' => 'Sutradara yang membawa aksi hebat di Kung Fu Panda.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tom McGrath', 'photo' => 'mcgrath.jpg', 'bio' => 'Kreator petualangan seru Madagascar.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Conrad Vernon', 'photo' => 'vernon.jpg', 'bio' => 'Sutradara film Monsters vs. Aliens.', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
