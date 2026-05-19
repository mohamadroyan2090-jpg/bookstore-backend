<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     DB::table('books')->insert([
            [
                'title' => 'Shrek: The Swamp Chronicles', 
                'description' => 'Kisah seorang ogre yang mendambakan ketenangan di rawa miliknya.', 
                'price' => 65000.00, 'stock' => 50, 'cover_photo' => 'shrek_book.jpg', 
                'genre_id' => 2, 'author_id' => 1, 'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'How to Train Your Dragon', 
                'description' => 'Petualangan Hiccup dan naga Night Fury bernama Toothless.', 
                'price' => 75000.00, 'stock' => 40, 'cover_photo' => 'httyd_book.jpg', 
                'genre_id' => 3, 'author_id' => 2, 'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Kung Fu Panda: Path of Destiny', 
                'description' => 'Perjalanan Po dari penjual mie menjadi Dragon Warrior.', 
                'price' => 60000.00, 'stock' => 60, 'cover_photo' => 'kfp_book.jpg', 
                'genre_id' => 1, 'author_id' => 3, 'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Madagascar: The Wild Escape', 
                'description' => 'Empat hewan kebun binatang yang terdampar di pulau liar.', 
                'price' => 55000.00, 'stock' => 35, 'cover_photo' => 'mad_book.jpg', 
                'genre_id' => 2, 'author_id' => 4, 'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Monsters vs. Aliens', 
                'description' => 'Tim monster rahasia pemerintah melawan invasi luar angkasa.', 
                'price' => 58000.00, 'stock' => 25, 'cover_photo' => 'mva_book.jpg', 
                'genre_id' => 4, 'author_id' => 5, 'created_at' => now(), 'updated_at' => now()
            ]
        ]);
    }
}
