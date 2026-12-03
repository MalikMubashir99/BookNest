<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Fiction', 'Non-Fiction', 'Fantasy', 'Science Fiction',
            'Mystery', 'Thriller', 'Romance', 'Horror',
            'Biography', 'History', 'Self-Help', 'Poetry',
            'Business', 'Philosophy', 'Young Adult', 'Classic',
        ];

        foreach ($genres as $name) {
            DB::table('genres')->insert([
                'name'       => $name,
                'slug'       => Str::slug($name),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}