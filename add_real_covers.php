<?php
// РЕАЛЬНОЕ ДОБАВЛЕНИЕ ОБЛОЖЕК - ПРОВЕРЕННЫЙ КОД
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "===================================================\n";
echo "РЕАЛЬНОЕ ДОБАВЛЕНИЕ ОБЛОЖЕК ДЛЯ ВСЕХ КНИГ\n";
echo "===================================================\n\n";

// 1. ПРОВЕРЯЕМ БАЗУ
echo "1. Проверяем базу данных...\n";

// Проверяем поле cover_url
$columns = \DB::select("SHOW COLUMNS FROM books");
$hasCoverUrl = false;

foreach ($columns as $col) {
    if ($col->Field == 'cover_url') {
        $hasCoverUrl = true;
        break;
    }
}

if (!$hasCoverUrl) {
    echo "   ✗ Поле 'cover_url' отсутствует. Добавляем...\n";
    \DB::statement("ALTER TABLE books ADD COLUMN cover_url VARCHAR(255) NULL AFTER genre");
    echo "   ✓ Поле добавлено!\n";
} else {
    echo "   ✓ Поле 'cover_url' есть\n";
}

echo "\n";

// 2. ВСТАВЬ СЮДА РЕАЛЬНЫЕ ССЫЛКИ ДЛЯ КАЖДОЙ КНИГИ!
// ЗАМЕНИ 'https://example.com/' на настоящие ссылки!
$bookCovers = [
    // ID: 4 - Мастер и Маргарита
    4 => 'https://knigochei.net/uploads/posts/2016-04/medium/1459841521_master-i-margarita.jpg',
    
    // ID: 5 - 1984
    5 => 'https://example.com/1984.jpg',
    
    // ID: 6 - Преступление и наказание
    6 => 'https://example.com/crime.jpg',
    
    // ID: 7 - Беги, кулпунай
    7 => 'https://example.com/begi-kulpynai.jpg',
    
    // ID: 8 - Кылым карытар бир күн
    8 => 'https://example.com/kylym.jpg',
    
    // ID: 9 - Сынган кылыч
    9 => 'https://example.com/syngan-kylich.jpg',
    
    // ID: 10 - Жамийла
    10 => 'https://example.com/jamila.jpg',
    
    // ID: 11 - Белый пароход
    11 => 'https://example.com/white-ship.jpg',
    
    // ID: 12 - И дольше века длится день
    12 => 'https://example.com/ive-buried.jpg',
    
    // ID: 13 - Плаха
    13 => 'https://example.com/the-executioner.jpg',
    
    // ID: 14 - Когда падают горы
    14 => 'https://example.com/when-mountains.jpg',
    
    // ID: 15 - Кыямат
    15 => 'https://example.com/kyiamat.jpg',
    
    // ID: 16 - Ак кеме (УЖЕ ЕСТЬ)
    16 => 'https://s.f.kz/prod/4461/4460431_1000.jpg',
    
    // ID: 17 - Кыргыздын баатырдык эпосу
    17 => 'https://example.com/epos.jpg',
    
    // ID: 18 - Курманжан датка
    18 => 'https://example.com/kurmanjan.jpg',
    
    // ID: 19 - Ак сакал
    19 => 'https://example.com/ak-sakal.jpg',
    
    // ID: 20 - Ак-Мөөр
    20 => 'https://example.com/ak-moor.jpg',
    
    // ID: 21 - Ала-Тоодон келген адам
    21 => 'https://example.com/ala-too.jpg',
    
    // ID: 22 - Көк асаба
    22 => 'https://example.com/kok-asaba.jpg',
    
    // ID: 23 - Акындар
    23 => 'https://example.com/akyndar.jpg',
    
    // ID: 24 - Үмүт
    24 => 'https://example.com/umut.jpg',
];

echo "2. Добавляем обложки...\n\n";

$updated = 0;
$errors = 0;

foreach ($bookCovers as $bookId => $coverUrl) {
    // Проверяем, есть ли такая книга
    $book = \DB::table('books')->where('id', $bookId)->first();
    
    if (!$book) {
        echo "   ✗ Книга ID {$bookId} не найдена в базе!\n";
        $errors++;
        continue;
    }
    
    // Пропускаем example.com ссылки (кроме ID 16, который уже есть)
    if ($bookId != 16 && strpos($coverUrl, 'example.com') !== false) {
        echo "   ⚠ ID {$bookId}: '{$book->title}' - НУЖНА ССЫЛКА!\n";
        echo "      Замени: {$coverUrl}\n";
        continue;
    }
    
    // Обновляем обложку
    try {
        $result = \DB::table('books')
            ->where('id', $bookId)
            ->update([
                'cover_url' => $coverUrl,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        
        if ($result) {
            echo "   ✓ ID {$bookId}: '{$book->title}' - ОБЛОЖКА ДОБАВЛЕНА!\n";
            echo "      Ссылка: {$coverUrl}\n";
            $updated++;
        } else {
            echo "   ⚠ ID {$bookId}: '{$book->title}' - не обновлено (возможно, уже такая ссылка)\n";
        }
    } catch (Exception $e) {
        echo "   ✗ ID {$bookId}: Ошибка - " . $e->getMessage() . "\n";
        $errors++;
    }
}

echo "\n";

// 3. ПРОВЕРЯЕМ РЕЗУЛЬТАТ
echo "3. Проверяем результат...\n";

$booksWithCovers = \DB::table('books')->whereNotNull('cover_url')->count();
$totalBooks = \DB::table('books')->count();

echo "   Всего книг: {$totalBooks}\n";
echo "   С обложками: {$booksWithCovers}\n";
echo "   Без обложек: " . ($totalBooks - $booksWithCovers) . "\n\n";

// Показываем книги без обложек
if ($booksWithCovers < $totalBooks) {
    echo "   Книги БЕЗ обложек:\n";
    $noCovers = \DB::table('books')->whereNull('cover_url')->get();
    foreach ($noCovers as $book) {
        echo "   - ID {$book->id}: {$book->title} ({$book->author})\n";
    }
}

echo "\n";

// 4. САМАЯ ВАЖНАЯ ЧАСТЬ - ГДЕ ИСКАТЬ ОБЛОЖКИ
echo "4. ГДЕ ИСКАТЬ ОБЛОЖКИ (реальные сайты):\n\n";

echo "   Для русских книг:\n";
echo "   • https://www.litres.ru/ - ищи книгу, копируй ссылку на обложку\n";
echo "   • https://www.labirint.ru/\n";
echo "   • https://www.ozon.ru/kz/\n\n";

echo "   Для кыргызских книг:\n";
echo "   • Google: 'название книги обложка'\n";
echo "   • https://kitep.kg/\n";
echo "   • https://namba.kg/\n\n";

echo "   КАК КОПИРОВАТЬ ССЫЛКУ:\n";
echo "   1. Открой картинку в браузере\n";
echo "   2. Нажми правой кнопкой на картинке\n";
echo "   3. Выбери 'Копировать адрес изображения'\n";
echo "   4. Вставь в массив \$bookCovers\n\n";

echo "   ПРИМЕРЫ РЕАЛЬНЫХ ССЫЛОК:\n";
echo "   • https://cv1.litres.ru/pub/c/cover_415/60526973.jpg (1984)\n";
echo "   • https://img4.labirint.ru/rc/68f0b239bb7d520a65dc69a178af73a5/363x561q80/books59/588418/cover.jpg?1563522609 (Мастер и Маргарита)\n";

echo "\n";

// 5. ДЕЛАЕМ ПРОСТОЙ ТЕСТ - ДОБАВИМ 2 ОБЛОЖКИ СРАЗУ
echo "5. ТЕСТ: Добавим 2 обложки сейчас?\n";
echo "   Введи 'да', если хочешь добавить обложки для:\n";
echo "   1. Мастер и Маргарита (ID: 4)\n";
echo "   2. 1984 (ID: 5)\n";
echo "   (да/нет): ";

$handle = fopen("php://stdin", "r");
$answer = trim(fgets($handle));

if (strtolower($answer) == 'да') {
    // Добавляем реальные ссылки для теста
    $testCovers = [
        4 => 'https://img4.labirint.ru/rc/68f0b239bb7d520a65dc69a178af73a5/363x561q80/books59/588418/cover.jpg?1563522609',
        5 => 'https://cv1.litres.ru/pub/c/cover_415/60526973.jpg'
    ];
    
    foreach ($testCovers as $id => $url) {
        \DB::table('books')->where('id', $id)->update(['cover_url' => $url]);
        $book = \DB::table('books')->where('id', $id)->first();
        echo "   ✓ Добавлена обложка для: {$book->title}\n";
    }
    
    echo "\n   ПРОВЕРЬТЕ САЙТ СЕЙЧАС!\n";
    echo "   Откройте: http://localhost/\n";
    echo "   У книг 'Мастер и Маргарита' и '1984' должны быть обложки!\n";
}

echo "\n===================================================\n";
echo "ЧТО ДЕЛАТЬ ДАЛЬШЕ:\n";
echo "1. Найди обложки через Google или сайты выше\n";
echo "2. Вставь ссылки в массив \$bookCovers (замени example.com)\n";
echo "3. Запусти этот файл снова: php add_real_covers.php\n";
echo "4. Проверь сайт: http://localhost/\n";
echo "===================================================\n";