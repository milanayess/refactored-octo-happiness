<?php
// test_connection.php
$config = [
    'host' => '127.0.0.1',
    'dbname' => 'booklib',
    'username' => 'root',
    'password' => '',
    'port' => 3306
];

echo "Тестируем прямое подключение к MySQL...\n\n";

try {
    // Подключаемся к серверу MySQL
    $dsn = "mysql:host={$config['host']};port={$config['port']};charset=utf8mb4";
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Подключение к MySQL серверу успешно!\n";
    
    // Проверяем доступ к базе booklib
    $pdo->exec("USE {$config['dbname']}");
    echo "✅ База данных '{$config['dbname']}' доступна!\n";
    
    // Проверяем таблицы
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "📊 Таблиц в базе: " . count($tables) . "\n";
    
    if (count($tables) > 0) {
        echo "Список таблиц:\n";
        foreach ($tables as $table) {
            echo "- $table\n";
        }
    } else {
        echo "ℹ️ Таблиц пока нет. Создадим позже.\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Ошибка: " . $e->getMessage() . "\n";
    echo "\nДиагностика:\n";
    
    if ($e->getCode() == 1049) {
        echo "1. База данных '{$config['dbname']}' не существует\n";
        echo "2. Создай её командой: CREATE DATABASE {$config['dbname']};\n";
    } elseif ($e->getCode() == 1045) {
        echo "1. Неверный логин/пароль MySQL\n";
        echo "2. Попробуй пароль: root\n";
        echo "3. Или оставь пустым\n";
    } else {
        echo "Код ошибки: " . $e->getCode() . "\n";
    }
}