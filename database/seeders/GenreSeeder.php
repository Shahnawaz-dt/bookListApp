<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre; // Don't forget to import the model

class GenreSeeder extends Seeder
{
    public function run()
    {
        $genres = [
            ['name' => 'Science Fiction'],
            ['name' => 'Fantasy'],
            ['name' => 'Mystery'],
            ['name' => 'Thriller'],
            ['name' => 'Romance'],
            ['name' => 'Non-Fiction'],
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }
    }
}