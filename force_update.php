<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Принудительно обновляем обложку
$updated = DB::table('books')
    ->where('id', 16)
    ->update([
        'cover_url' => 'https://s.f.kz/prod/4461/4460431_1000.jpg',
        'updated_at' => date('Y-m-d H:i:s')
    ]);

if ($updated) {
    echo "✓ Обложка обновлена!\n";
    
    // Проверяем
    $book = DB::table('books')->where('id', 16)->first();
    echo "Название: {$book->title}\n";
    echo "Обложка: {$book->cover_url}\n";
}

// Очищаем кэш Laravel
echo "\nОчищаем кэш...\n";
system('php artisan cache:clear');
system('php artisan view:clear');
system('php artisan config:clear');
system('php artisan route:clear');

echo "\nГотово! Обнови страницу с книгами.\n";