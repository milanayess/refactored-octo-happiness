<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            BooksTableSeeder::class,      // Старые книги
            KyrgyzBooksSeeder::class,     // Новые кыргызские книги
        ]);
    }
}