<?php
// Проверка базы данных и книг + ДОБАВЛЕНИЕ ОБЛОЖЕК ДЛЯ ВСЕХ КНИГ

echo "=== ЗАПУСК ПРОВЕРКИ И ДОБАВЛЕНИЯ ОБЛОЖЕК ===\n\n";

// 1. Подключаем Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "✓ Laravel подключен\n\n";

// 2. Проверяем подключение к базе
try {
    \DB::connection()->getPdo();
    echo "✓ Подключение к базе данных успешно\n";
} catch (\Exception $e) {
    echo "✗ Ошибка подключения к БД: " . $e->getMessage() . "\n";
    exit;
}

echo "\n";

// 3. Проверяем столбцы таблицы 'books'
echo "=== СТОЛБЦЫ ТАБЛИЦЫ 'books' ===\n";
$columns = \DB::select('SHOW COLUMNS FROM books');

if (empty($columns)) {
    echo "Таблица 'books' не найдена или пуста!\n";
} else {
    foreach ($columns as $column) {
        $required = $column->Null == 'NO' ? 'NOT NULL' : 'NULL';
        echo "- {$column->Field} ({$column->Type}) {$required}\n";
    }
}

echo "\n";

// 4. Ищем поле cover_url
$hasCoverUrl = false;
foreach ($columns as $column) {
    if ($column->Field == 'cover_url') {
        $hasCoverUrl = true;
        break;
    }
}

if ($hasCoverUrl) {
    echo "✓ Поле 'cover_url' найдено в таблице\n";
} else {
    echo "✗ Поле 'cover_url' НЕ найдено в таблице!\n";
    echo "Создаем поле...\n";
    
    try {
        \DB::statement("ALTER TABLE books ADD COLUMN cover_url VARCHAR(255) NULL AFTER genre");
        echo "✓ Поле 'cover_url' создано!\n";
        $hasCoverUrl = true;
    } catch (\Exception $e) {
        echo "✗ Ошибка создания поля: " . $e->getMessage() . "\n";
    }
}

echo "\n";

// 5. Проверяем книги в базе
echo "=== КНИГИ В БАЗЕ ДАННЫХ ===\n";
$books = \DB::table('books')->orderBy('id')->get();

if ($books->isEmpty()) {
    echo "В базе нет книг!\n";
} else {
    echo "Найдено книг: " . $books->count() . "\n\n";
    
    foreach ($books as $index => $book) {
        echo "КНИГА #" . ($index + 1) . " (ID: {$book->id}):\n";
        echo "  Название: " . $book->title . "\n";
        echo "  Автор: " . $book->author . "\n";
        echo "  Жанр: " . $book->genre . "\n";
        echo "  Год: " . ($book->year ?? 'не указан') . "\n";
        echo "  Обложка: " . ($book->cover_url ?? 'NULL') . "\n";
        echo "\n";
    }
}

echo "\n";

// 6. Если поле cover_url есть, но пустое - предлагаем добавить ОБЛОЖКИ ДЛЯ ВСЕХ КНИГ
if ($hasCoverUrl) {
    echo "=== ДОБАВЛЕНИЕ ОБЛОЖЕК ДЛЯ ВСЕХ КНИГ ===\n";
    
    // Проверяем книги без обложек
    $booksWithoutCover = \DB::table('books')->whereNull('cover_url')->get();
    
    if ($booksWithoutCover->count() > 0) {
        echo "Книг без обложек: " . $booksWithoutCover->count() . "\n\n";
        
        // Массив с ссылками на обложки (ЗАПОЛНИ ЭТОТ МАССИВ!)
        $bookCovers = [
            // ID книги => 'ссылка_на_обложку',
            // Примеры:
            4 => 'https://img4.labirint.ru/rc/68f0b239bb7d520a65dc69a178af73a5/363x561q80/books59/588418/cover.jpg?1563522609', // Мастер и Маргарита
            5 => 'https://cv1.litres.ru/pub/c/cover_415/60526973.jpg', // 1984
            6 => 'https://example.com/crime.jpg', // Преступление и наказание
            7 => 'https://example.com/begi.jpg', // Беги, кулпунай
            8 => 'https://example.com/kylym.jpg', // Кылым карытар бир күн
            9 => 'https://example.com/syngan.jpg', // Сынган кылыч
            10 => 'https://example.com/jamila.jpg', // Жамийла
            11 => 'https://example.com/white-ship.jpg', // Белый пароход
            12 => 'https://example.com/ive-buried.jpg', // И дольше века длится день
            13 => 'https://example.com/the-executioner.jpg', // Плаха
            14 => 'https://example.com/when-mountains.jpg', // Когда падают горы
            15 => 'https://example.com/kyiamat.jpg', // Кыямат
            // 16 => 'https://s.f.kz/prod/4461/4460431_1000.jpg', // Ак кеме (уже есть)
            17 => 'https://example.com/epos.jpg', // Кыргыздын баатырдык эпосу
            18 => 'https://example.com/kurmanjan.jpg', // Курманжан датка
            19 => 'https://example.com/ak-sakal.jpg', // Ак сакал
            20 => 'https://example.com/ak-moor.jpg', // Ак-Мөөр
            21 => 'https://example.com/ala-too.jpg', // Ала-Тоодон келген адам
            22 => 'https://example.com/kok-asaba.jpg', // Көк асаба
            23 => 'https://example.com/akyndar.jpg', // Акындар
            24 => 'https://example.com/umut.jpg', // Үмүт
        ];
        
        echo "Хочешь добавить обложки? (да/нет): ";
        $handle = fopen("php://stdin", "r");
        $answer = trim(fgets($handle));
        
        if (strtolower($answer) == 'да' || strtolower($answer) == 'yes') {
            echo "\n=== ДОБАВЛЕНИЕ ОБЛОЖЕК ===\n\n";
            
            $added = 0;
            $skipped = 0;
            
            foreach ($booksWithoutCover as $book) {
                $bookId = $book->id;
                $bookTitle = $book->title;
                
                // Проверяем, есть ли ссылка для этой книги в массиве
                if (isset($bookCovers[$bookId]) && $bookCovers[$bookId] !== 'https://example.com/') {
                    $coverUrl = $bookCovers[$bookId];
                    
                    // Проверяем, не example ли это ссылка
                    if (strpos($coverUrl, 'example.com') !== false) {
                        echo "⚠ ID {$bookId}: '{$bookTitle}' - НУЖНО НАЙТИ ССЫЛКУ!\n";
                        echo "   Текущая: {$coverUrl}\n";
                        $skipped++;
                        continue;
                    }
                    
                    // Добавляем обложку
                    try {
                        \DB::table('books')
                            ->where('id', $bookId)
                            ->update(['cover_url' => $coverUrl]);
                        
                        echo "✓ ID {$bookId}: '{$bookTitle}' - ОБЛОЖКА ДОБАВЛЕНА!\n";
                        echo "   Ссылка: {$coverUrl}\n";
                        $added++;
                    } catch (\Exception $e) {
                        echo "✗ ID {$bookId}: '{$bookTitle}' - ОШИБКА: " . $e->getMessage() . "\n";
                        $skipped++;
                    }
                } else {
                    echo "? ID {$bookId}: '{$bookTitle}' - нет ссылки в массиве \$bookCovers\n";
                    $skipped++;
                }
                
                echo "\n";
            }
            
            echo "=== ИТОГ ===\n";
            echo "Добавлено: {$added} обложек\n";
            echo "Пропущено: {$skipped} книг\n";
            
            if ($added > 0) {
                echo "\n✓ ОБЛОЖКИ ДОБАВЛЕНЫ! ПРОВЕРЬТЕ САЙТ: http://localhost/\n";
            }
            
        } else {
            echo "\n=== ИНСТРУКЦИЯ ===\n";
            echo "1. Найди обложки для книг через Google Images\n";
            echo "2. Вставь ссылки в массив \$bookCovers (строки 80-104)\n";
            echo "3. Замени 'https://example.com/' на реальные ссылки\n";
            echo "4. Запусти скрипт снова: php check.php\n";
            echo "5. Введи 'да', когда спросит\n";
        }
    } else {
        echo "✓ У всех книг есть обложки!\n";
        
        // Показываем статистику
        $totalBooks = \DB::table('books')->count();
        $withCovers = \DB::table('books')->whereNotNull('cover_url')->count();
        
        echo "\nСтатистика:\n";
        echo "- Всего книг: {$totalBooks}\n";
        echo "- С обложками: {$withCovers}\n";
        echo "- Без обложек: " . ($totalBooks - $withCovers) . "\n";
    }
}

echo "\n=== СОВЕТЫ ПО ПОИСКУ ОБЛОЖЕК ===\n";
echo "1. Для русских книг (ID 4,5,6):\n";
echo "   - Google: 'Мастер и Маргарита обложка книги'\n";
echo "   - Сайт litres.ru - там есть обложки\n";
echo "2. Для кыргызских книг:\n";
echo "   - Google: 'Акындар книга обложка'\n";
echo "   - Сайт kitep.kg\n";
echo "3. Как скопировать ссылку:\n";
echo "   - Открой картинку в браузере\n";
echo "   - Правая кнопка → Копировать адрес изображения\n";

echo "\n=== ПРИМЕР РЕАЛЬНЫХ ССЫЛОК ===\n";
echo "1. Мастер и Маргарита:\n";
echo "   https://img4.labirint.ru/rc/68f0b239bb7d520a65dc69a178af73a5/363x561q80/books59/588418/cover.jpg?1563522609\n\n";
echo "2. 1984:\n";
echo "   https://cv1.litres.ru/pub/c/cover_415/60526973.jpg\n\n";
echo "3. Жамийла:\n";
echo "   https://www.litres.ru/pic/300x444/6748079_6748079.jpg\n";

echo "\n=== ПРОВЕРКА ЗАВЕРШЕНА ===\n";
echo "Запусти снова и введи 'да', чтобы добавить обложки!\n";