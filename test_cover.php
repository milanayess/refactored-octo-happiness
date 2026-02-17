<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Проверяем книгу ID 16
$book = DB::table('books')->where('id', 16)->first();

echo "=== ПРОВЕРКА КНИГИ ID 16 ===\n";
echo "Название: " . $book->title . "\n";
echo "Обложка: " . ($book->cover_url ?? 'NULL') . "\n";
echo "==========================\n\n";

// Проверяем все книги с обложками
echo "=== ВСЕ КНИГИ С ОБЛОЖКАМИ ===\n";
$books = DB::table('books')->whereNotNull('cover_url')->get();
foreach ($books as $b) {
    echo "ID {$b->id}: {$b->title}\n";
    echo "Ссылка: {$b->cover_url}\n\n";
}