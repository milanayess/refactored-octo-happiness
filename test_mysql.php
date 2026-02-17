<?php
// test_mysql.php
echo "=== Тест подключения к MySQL ===\n\n";

// Попробуем разные варианты пароля для WAMP
$configs = [
    ['pass' => '', 'desc' => 'Пустой пароль'],
    ['pass' => 'root', 'desc' => 'Пароль "root"'],
];

foreach ($configs as $config) {
    echo "Пробуем: {$config['desc']}... ";
    
    try {
        $pdo = new PDO(
            'mysql:host=127.0.0.1;port=3306;charset=utf8mb4',
            'root',
            $config['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        echo "✅ УСПЕХ!\n";
        
        // Показываем информацию
        $version = $pdo->query('SELECT VERSION()')->fetchColumn();
        echo "   Версия MySQL: $version\n";
        
        // Показываем базы данных
        $databases = $pdo->query('SHOW DATABASES')->fetchAll(PDO::FETCH_COLUMN);
        echo "   Найдено баз данных: " . count($databases) . "\n";
        
        // Проверяем, есть ли уже наша база
        if (in_array('booklib', $databases)) {
            echo "   ✅ База 'booklib' уже существует\n";
        } else {
            echo "   📝 Базы 'booklib' нет, создадим позже\n";
        }
        
        break; // Если успех - останавливаемся
        
    } catch (PDOException $e) {
        echo "❌ ОШИБКА: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

// Если все варианты не сработали
if (!isset($pdo)) {
    echo "\n⚠️  Не удалось подключиться. Возможные решения:\n";
    echo "1. Проверь пароль root пользователя в phpMyAdmin\n";
    echo "2. Запусти WAMP полностью (зелёная иконка)\n";
    echo "3. Порт может быть не 3306. Проверь настройки WAMP\n";
}