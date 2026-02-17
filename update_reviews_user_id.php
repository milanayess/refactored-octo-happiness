<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Обновление рецензий...\n";

// Получаем всех пользователей
$users = DB::table('users')->get();

if ($users->count() == 0) {
    echo "Нет пользователей. Создадим тестового?\n";
    exit;
}

// Для каждой рецензии без user_id назначаем первого пользователя
$reviews = DB::table('reviews')->whereNull('user_id')->get();

foreach ($reviews as $review) {
    // Берем первого пользователя (или можно создать логику по автору)
    $userId = $users->first()->id;
    
    DB::table('reviews')
        ->where('id', $review->id)
        ->update(['user_id' => $userId]);
    
    echo "✓ Рецензия ID {$review->id} привязана к пользователю ID {$userId}\n";
}

echo "Готово! Все рецензии обновлены.\n";