<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddBookCoversSeeder extends Seeder
{
    public function run(): void
    {
        echo "=== Добавление обложек для книг ===\n";
        
        // Массив книг и их обложек
        $booksCovers = [
            // Ак кеме
            [
                'title_pattern' => '%кеме%',
                'cover_url' => 'https://s.f.kz/prod/4461/4460431_1000.jpg',
                'book_name' => 'Ак кеме'
            ],
            
            // Ак / Акындар (нужно найти обложку)
            [
                'title_pattern' => '%акын%',
                'cover_url' => 'https://sputnik.kg/img/07e6/08/0e/1066757749_0:0:960:1351_1920x0_80_0_0_d2f01ed81e54b654ea17fed35627db0f.jpg',
                'book_name' => 'Акындар'
            ],
            
            // Үмүт (нужно найти обложку)
            [
                'title_pattern' => '%үмүт%',
                'cover_url' => 'https://bookhouse.kg/media/galleryphoto/2022/10/d8913aee-c76c-4142-aa28-8cec78c20d0a.jpeg.600x780_q94.jpg', // Пока null - позже найдешь
                'book_name' => 'Үмүт'
            ],
        ];
        
        // Добавляем обложки
        foreach ($booksCovers as $book) {
            if ($book['cover_url']) {
                $updated = DB::table('books')
                    ->where('title', 'like', $book['title_pattern'])
                    ->update([
                        'cover_url' => $book['cover_url'],
                        'updated_at' => now()
                    ]);
                
                if ($updated) {
                    echo "✓ Добавлена обложка для '{$book['book_name']}'\n";
                    echo "  Ссылка: {$book['cover_url']}\n";
                } else {
                    echo "✗ Не найдена книга: '{$book['book_name']}'\n";
                }
            } else {
                echo "? Нужно найти обложку для '{$book['book_name']}'\n";
            }
        }
        
        echo "\n=== Инструкция ===\n";
        echo "1. Найди обложки для остальных книг через Google Images\n";
        echo "2. Обнови ссылки в этом файле\n";
        echo "3. Запусти команду: php artisan db:seed --class=AddBookCoversSeeder\n";
    }
}