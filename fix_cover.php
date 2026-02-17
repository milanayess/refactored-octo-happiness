<?php
// Исправление базы данных - исправленная версия
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "===================================\n";
echo "ИСПРАВЛЕНИЕ БАЗЫ ДАННЫХ - ВЕРСИЯ 2\n";
echo "===================================\n\n";

// 1. ПРОВЕРЯЕМ, ЕСТЬ ЛИ УЖЕ ПОЛЕ
echo "1. Проверяем, есть ли поле 'cover_url'...\n";

$columns = \DB::select("SHOW COLUMNS FROM books");
$hasCoverUrl = false;

foreach ($columns as $col) {
    if ($col->Field == 'cover_url') {
        $hasCoverUrl = true;
        break;
    }
}

if (!$hasCoverUrl) {
    echo "   ✗ Поле 'cover_url' отсутствует. Добавляем...\n";
    
    try {
        // Простой ALTER TABLE без IF NOT EXISTS
        \DB::statement("ALTER TABLE books ADD COLUMN cover_url VARCHAR(255) NULL AFTER genre");
        echo "   ✓ Поле 'cover_url' успешно добавлено!\n";
        $hasCoverUrl = true;
    } catch (Exception $e) {
        echo "   ✗ Ошибка при добавлении поля: " . $e->getMessage() . "\n";
        // Пробуем другой вариант
        try {
            \DB::statement("ALTER TABLE books ADD cover_url VARCHAR(255) NULL");
            echo "   ✓ Поле добавлено (без указания позиции)\n";
            $hasCoverUrl = true;
        } catch (Exception $e2) {
            echo "   ✗ Вторая попытка тоже не удалась: " . $e2->getMessage() . "\n";
            exit;
        }
    }
} else {
    echo "   ✓ Поле 'cover_url' уже существует\n";
}

echo "\n";

// 2. ПРОВЕРЯЕМ СТРУКТУРУ ТАБЛИЦЫ
echo "2. Актуальная структура таблицы books:\n";

$columns = \DB::select("SHOW COLUMNS FROM books");
foreach ($columns as $col) {
    $isCover = ($col->Field == 'cover_url') ? " ← cover_url!" : "";
    echo "   - " . $col->Field . $isCover . "\n";
}

echo "\n";

// 3. ДОБАВЛЯЕМ ОБЛОЖКУ ДЛЯ "АК КЕМЕ"
echo "3. Добавляем обложку для книги 'Ак кеме'...\n";

if (!$hasCoverUrl) {
    echo "   ✗ Нельзя добавить обложку - поле не создано\n";
    exit;
}

// Ищем книгу
$book = \DB::table('books')
    ->where('title', 'like', '%ак кеме%')
    ->orWhere('title', 'like', '%кеме%')
    ->orWhere('id', 16)
    ->first();

if ($book) {
    echo "   Найдена книга: '{$book->title}' (ID: {$book->id}, Автор: {$book->author})\n";
    
    try {
        \DB::table('books')
            ->where('id', $book->id)
            ->update([
                'cover_url' => 'https://s.f.kz/prod/4461/4460431_1000.jpg',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        
        echo "   ✓ Обложка добавлена!\n";
        
        // Проверяем
        $check = \DB::table('books')->where('id', $book->id)->first();
        echo "   Проверка: cover_url = '" . ($check->cover_url ?? 'NULL') . "'\n";
    } catch (Exception $e) {
        echo "   ✗ Ошибка при обновлении: " . $e->getMessage() . "\n";
    }
} else {
    echo "   ✗ Книга не найдена\n";
    echo "   Список всех книг:\n";
    $allBooks = \DB::table('books')->select('id', 'title')->get();
    foreach ($allBooks as $b) {
        echo "   - ID {$b->id}: {$b->title}\n";
    }
}

echo "\n";

// 4. ДОБАВЛЯЕМ ОБЛОЖКУ ДЛЯ "1984"
echo "3. Добавляем обложку для книги '1984'...\n";

if (!$hasCoverUrl) {
    echo "   ✗ Нельзя добавить обложку - поле не создано\n";
    exit;
}

// Ищем книгу
$book = \DB::table('books')
    ->where('title', 'like', '%1984%')
    ->orWhere('title', 'like', '%1984%')
    ->orWhere('id', 5)
    ->first();

if ($book) {
    echo "   Найдена книга: '{$book->title}' (ID: {$book->id}, Автор: {$book->author})\n";
    
    try {
        \DB::table('books')
            ->where('id', $book->id)
            ->update([
                'cover_url' => 'https://ostrovknig.ru/upload/iblock/837/8379a72d976b0e9c0760947f17bfc81d.jpeg',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        
        echo "   ✓ Обложка добавлена!\n";
        
        // Проверяем
        $check = \DB::table('books')->where('id', $book->id)->first();
        echo "   Проверка: cover_url = '" . ($check->cover_url ?? 'NULL') . "'\n";
    } catch (Exception $e) {
        echo "   ✗ Ошибка при обновлении: " . $e->getMessage() . "\n";
    }
} else {
    echo "   ✗ Книга не найдена\n";
    echo "   Список всех книг:\n";
    $allBooks = \DB::table('books')->select('id', 'title')->get();
    foreach ($allBooks as $b) {
        echo "   - ID {$b->id}: {$b->title}\n";
    }
}

echo "\n";

// 4. БЫСТРАЯ ПРОВЕРКА НА САЙТЕ
echo "4. Быстрая проверка:\n";
echo "   Открой в браузере: http://localhost/\n";
echo "   Или: http://localhost/books\n";
echo "   У книги 'Ак кеме' должна быть обложка!\n";

echo "\n===================================\n";
echo "ГОТОВО!\n";
echo "===================================\n";