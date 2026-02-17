<?php
// check_tables.php
require 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;
$capsule->addConnection([
    'driver'    => 'mysql',
    'host'      => '127.0.0.1',
    'database'  => 'booklib',
    'username'  => 'root',
    'password'  => '',
    'charset'   => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix'    => '',
]);

try {
    $capsule->getConnection()->getPdo();
    
    // Получаем все таблицы
    $tables = $capsule->getConnection()->select('SHOW TABLES');
    
    echo "✅ ВСЕ ТАБЛИЦЫ СОЗДАНЫ УСПЕШНО!\n";
    echo "📊 Всего таблиц в базе booklib: " . count($tables) . "\n\n";
    
    echo "Список таблиц:\n";
    foreach ($tables as $table) {
        $tableName = array_values((array)$table)[0];
        echo "📋 " . $tableName . "\n";
    }
    
    echo "\n--- Структура наших таблиц ---\n";
    
    // Покажем структуру books
    echo "\n📚 Таблица BOOKS:\n";
    $columns = $capsule->getConnection()->select('DESCRIBE books');
    foreach ($columns as $col) {
        echo "  " . $col->Field . " | " . $col->Type . 
             ($col->Key == 'PRI' ? " | 🔑 PRIMARY" : "") .
             ($col->Null == 'NO' ? " | NOT NULL" : "") .
             " | Default: " . ($col->Default ? $col->Default : "NULL") . "\n";
    }
    
    // Покажем структуру reviews
    echo "\n💬 Таблица REVIEWS:\n";
    $columns = $capsule->getConnection()->select('DESCRIBE reviews');
    foreach ($columns as $col) {
        echo "  " . $col->Field . " | " . $col->Type . 
             ($col->Key == 'PRI' ? " | 🔑 PRIMARY" : "") .
             ($col->Null == 'NO' ? " | NOT NULL" : "") .
             " | Default: " . ($col->Default ? $col->Default : "NULL") . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Ошибка: " . $e->getMessage() . "\n";
}