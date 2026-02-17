<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ДОБАВЛЕНИЕ ОБЛОЖЕК ДЛЯ КНИГ ===\n\n";

// Массив книг и их обложек (будешь заполнять по мере поиска)
$booksToUpdate = [
    [
        'id' => 4,
        'title' => 'Мастер и Маргарита',
        'cover_url' => 'https://knigochei.net/uploads/posts/2016-04/medium/1459841521_master-i-margarita.jpg' // Найди реальную ссылку
    ],
    [
        'id' => 5, 
        'title' => '1984',
        'cover_url' => 'https://imo10.labirint.ru/books/882183/cover.jpg/484-0'
    ],
    [
        'id' => 6,
        'title' => 'Преступление и наказание', 
        'cover_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGfgt_WfzTVLvBwN2W6AQAR7N3vBnyCkk5ag&s'
    ],
    [
        'id' => 23,
        'title' => 'Акындар',
        'cover_url' => '' // Пусто - нужно найти
    ],
    [
        'id' => 24,
        'title' => 'Үмүт',
        'cover_url' => '' // Пусто - нужно найти
    ]
];

foreach ($booksToUpdate as $book) {
    if (!empty($book['cover_url'])) {
        \DB::table('books')
            ->where('id', $book['id'])
            ->update(['cover_url' => $book['cover_url']]);
        
        echo "✓ Добавлена обложка для: {$book['title']}\n";
    } else {
        echo "? Нужно найти обложку для: {$book['title']}\n";
    }
}

echo "\n=== ИНСТРУКЦИЯ ===\n";
echo "1. Найди обложки через Google Images\n";
echo "2. Вставь ссылки в массив \$booksToUpdate\n";
echo "3. Запусти этот скрипт снова\n";
echo "\n=== Готово! Проверь сайт ===\n";