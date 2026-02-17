<?php
// create_db.php
echo "Создание базы данных...\n";

try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', '');
    $pdo->exec('CREATE DATABASE IF NOT EXISTS booklib CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    echo "✅ База данных booklib создана успешно!\n";
    
    // Проверим
    $databases = $pdo->query('SHOW DATABASES')->fetchAll(PDO::FETCH_COLUMN);
    echo "📁 Список баз данных:\n";
    foreach ($databases as $db) {
        echo "- " . $db . ($db == 'booklib' ? ' ✅' : '') . "\n";
    }
    
} catch(PDOException $e) {
    echo "❌ Ошибка: " . $e->getMessage() . "\n";
}