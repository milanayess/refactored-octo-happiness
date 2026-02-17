<?php
// test_laravel_db.php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

try {
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    // Тестируем подключение
    DB::connection()->getPdo();
    echo "✅ Подключение к базе данных успешно!\n";
    echo "📊 Имя базы: " . DB::connection()->getDatabaseName() . "\n";
    
} catch (Exception $e) {
    echo "❌ Ошибка подключения: " . $e->getMessage() . "\n";
}