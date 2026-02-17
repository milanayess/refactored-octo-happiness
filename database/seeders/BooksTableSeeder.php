<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BooksTableSeeder extends Seeder
{
    public function run()
    {
        // Очищаем таблицы
        DB::table('reviews')->delete();
        DB::table('books')->delete();
        
        echo "Добавление книг...\n";
        
        // Добавляем книги
        $books = [
            [
                'title' => 'Мастер и Маргарита',
                'author' => 'Михаил Булгаков',
                'description' => 'Роман Михаила Булгакова, работа над которым началась в конце 1920-х годов и продолжалась вплоть до смерти писателя.',
                'year' => 1967,
                'genre' => 'Роман',
                'rating' => 4.8,
                'reviews_count' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '1984',
                'author' => 'Джордж Оруэлл',
                'description' => 'Роман-антиутопия, изображающий тоталитарное общество под постоянным наблюдением.',
                'year' => 1949,
                'genre' => 'Антиутопия',
                'rating' => 4.9,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Преступление и наказание',
                'author' => 'Фёдор Достоевский',
                'description' => 'Роман о бывшем студенте Родионе Раскольникове, совершившем убийство.',
                'year' => 1866,
                'genre' => 'Роман',
                'rating' => 4.7,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        
        foreach ($books as $book) {
            $bookId = DB::table('books')->insertGetId($book);
            echo "✅ Добавлена книга: {$book['title']}\n";
            
            // Добавляем рецензии для каждой книги
            $reviews = [
                [
                    'book_id' => $bookId,
                    'author_name' => 'Анна К.',
                    'content' => 'Отличная книга! Рекомендую всем к прочтению.',
                    'rating' => 5,
                    'likes' => 10,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'book_id' => $bookId,
                    'author_name' => 'Дмитрий С.',
                    'content' => 'Интересный сюжет, но немного затянуто.',
                    'rating' => 4,
                    'likes' => 5,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];
            
            DB::table('reviews')->insert($reviews);
            echo "   📝 Добавлено рецензий: " . count($reviews) . "\n";
        }
        
        echo "\n✅ Всего добавлено: " . count($books) . " книг\n";
    }
}