<?php
// check_tables_simple.php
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

$capsule->setAsGlobal();

try {
    $pdo = $capsule->getConnection()->getPdo();
    echo "✅ Подключение к MySQL успешно!\n";
    
    // Получаем все таблицы
    $tables = $capsule->getConnection()->select('SHOW TABLES');
    $dbName = array_values((array)$tables[0])[0];
    
    echo "📊 Всего таблиц: " . count($tables) . "\n\n";
    
    foreach ($tables as $table) {
        $tableName = array_values((array)$table)[0];
        echo "- " . $tableName . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Ошибка: " . $e->getMessage() . "\n";
}