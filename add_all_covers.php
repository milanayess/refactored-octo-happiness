<?php
// ============================================
// ДОБАВЛЕНИЕ ОБЛОЖЕК ДЛЯ ВСЕХ 21 КНИГ
// ============================================

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "============================================\n";
echo "    ДОБАВЛЕНИЕ ОБЛОЖЕК ДЛЯ ВСЕХ КНИГ\n";
echo "============================================\n\n";

// -------------------------------------------------
// ВСТАВЛЯЙ ССЫЛКИ СЮДА - ЗАМЕНИ example.com на реальные ссылки!
// -------------------------------------------------
$bookCovers = [
    // ID: 4 - Мастер и Маргарита
    4 => 'https://knigochei.net/uploads/posts/2016-04/medium/1459841521_master-i-margarita.jpg',
    
    // ID: 5 - 1984
    5 => 'https://fantasy-worlds.org/img/full/116/11604.jpg',
    
    // ID: 6 - Преступление и наказание
    6 => 'https://bookhouse.kg/media/galleryphoto/2023/4/749728f0-bd76-4051-97b7-edd6a28de05b.jpg.600x780_q94.jpg',
    
    // ID: 7 - Беги, кулпунай
    7 => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTHFBQUvy3QXGQnu3v_JorZ28amVF-95zZ8yw&s',
    
    // ID: 8 - Кылым карытар бир күн
    8 => 'https://bookhouse.kg/media/galleryphoto/2019/9/97ee183d-875c-4e11-991a-b6dd399b9029.jpg',
    
    // ID: 9 - Сынган кылыч
    9 => 'https://bookhouse.kg/media/galleryphoto/2022/4/bda94cd3-748d-4e3e-b90d-058e6a9c9955.jpeg.600x780_q94.jpg',
    
    // ID: 10 - Жамийла
    10 => 'https://fantlab.ru/images/editions/orig/200832?r=1496027423',
    
    // ID: 11 - Белый пароход
    11 => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRVMnVNjsj-6Ctf7Fgyj35p6eaT3aMDj4_0Kg&s',
    
    // ID: 12 - И дольше века длится день
    12 => 'https://cdn.azbooka.ru/cv/w1100/67845217-e45b-41b8-ba94-af1aebd6ebba.jpg',
    
    // ID: 13 - Плаха
    13 => 'https://imo10.labirint.ru/books/553589/cover.jpg/242-0',
    
    // ID: 14 - Когда падают горы
    14 => 'https://cdn.azbooka.ru/cv/w1100/c1e331b6-a4e3-442e-8390-b6beedb61400.jpg',
    
    // ID: 15 - Кыямат
    15 => 'https://s3.m-market.kg/media/products_images/0291fd31-2221-40e9-89d1-7b4d09dd7196.png',
    
    // ID: 16 - Ак кеме (УЖЕ ЕСТЬ)
    16 => 'https://s.f.kz/prod/4461/4460431_1000.jpg',
    
    // ID: 17 - Кыргыздын баатырдык эпосу
    17 => 'https://osmon.media/wp-content/uploads/6bf6da12-0ed4-4ee5-9bcb-d819c3157764-e1713781984917-672x430.jpg',
    
    // ID: 18 - Курманжан датка
    18 => 'https://upload.wikimedia.org/wikipedia/commons/f/fc/Kurmandjan.jpg',
    
    // ID: 19 - Ак сакал
    19 => 'https://i.pinimg.com/736x/0f/b1/9d/0fb19da3ce4e8896dd7f0bcb6f7c6f85.jpg',
    
    // ID: 20 - Ак-Мөөр
    20 => 'https://new.bizdin.kg/media/book_img/%D0%90%D0%BA_%D0%9C%D3%A9%D3%A9%D1%80.webp',
    
    // ID: 21 - Ала-Тоодон келген адам
    21 => 'https://aryba.kg/uploads/posts/2023-12/1702569138_images.jpg',
    
    // ID: 22 - Көк асаба
    22 => 'https://new.bizdin.kg/media/book_img/kok-asaba_waw1Wrc_ltPPnpN.jpg',
    
    // ID: 23 - Акындар
    23 => 'https://lh4.googleusercontent.com/proxy/8rfhRVjWsLMaeZeu9IFf1LUcZ2Yrm2gDC5LLo9R_yL3px63ATXrDyf9jGTZpdR2ETvCJeqwmhC8o5p-ghYCBqlUTAf0FyqDKotzFY2b500mfmSvVMppEh5Ta',
    
    // ID: 24 - Үмүт
    24 => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT-6_jje0CjCWYBVWMrKVm1DkDNec4e0Vzrjg&s',
];

// ============================================
// НЕ ТРОГАЙ КОД НИЖЕ - ПРОСТО ЗАПУСКАЙ!
// ============================================

echo "Проверяем книги в базе...\n\n";

$added = 0;
$skipped = 0;
$notFound = 0;

foreach ($bookCovers as $bookId => $coverUrl) {
    // Проверяем, есть ли такая книга
    $book = DB::table('books')->where('id', $bookId)->first();
    
    if (!$book) {
        echo "❌ Книга ID {$bookId} не найдена в базе!\n";
        $notFound++;
        continue;
    }
    
    // Пропускаем example.com ссылки (кроме ID 16)
    if ($bookId != 16 && strpos($coverUrl, 'example.com') !== false) {
        echo "⏳ ID {$bookId}: {$book->title}\n";
        echo "   ⚠ НУЖНА ССЫЛКА! Найди обложку и вставь в массив\n\n";
        $skipped++;
        continue;
    }
    
    // ДОБАВЛЯЕМ ОБЛОЖКУ!
    try {
        DB::table('books')
            ->where('id', $bookId)
            ->update([
                'cover_url' => $coverUrl,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        
        echo "✅ ID {$bookId}: {$book->title}\n";
        echo "   Обложка ДОБАВЛЕНА!\n";
        echo "   Ссылка: {$coverUrl}\n\n";
        $added++;
        
    } catch (Exception $e) {
        echo "❌ Ошибка для ID {$bookId}: " . $e->getMessage() . "\n\n";
        $skipped++;
    }
}

// ============================================
// ИТОГИ
// ============================================
echo "============================================\n";
echo "              РЕЗУЛЬТАТ\n";
echo "============================================\n";
echo "✅ Добавлено обложек: {$added}\n";
echo "⏳ Пропущено (нет ссылки): {$skipped}\n";
echo "❌ Книг не найдено: {$notFound}\n";
echo "============================================\n\n";

// ============================================
// ПОКАЗЫВАЕМ КНИГИ БЕЗ ОБЛОЖЕК
// ============================================
$noCovers = DB::table('books')->whereNull('cover_url')->get();
if ($noCovers->count() > 0) {
    echo "📚 КНИГИ БЕЗ ОБЛОЖЕК:\n";
    foreach ($noCovers as $book) {
        echo "   • ID {$book->id}: {$book->title} - {$book->author}\n";
    }
    echo "\n";
}

// ============================================
// ИНСТРУКЦИЯ
// ============================================
echo "============================================\n";
echo "         КАК ДОБАВИТЬ ОСТАЛЬНЫЕ\n";
echo "============================================\n";
echo "1. Найди обложку в Google (правый клик → Копировать адрес)\n";
echo "2. Открой этот файл, найди ID книги\n";
echo "3. Замени 'https://example.com/...' на реальную ссылку\n";
echo "4. Запусти снова: php add_all_covers.php\n\n";

echo "ПРИМЕРЫ РЕАЛЬНЫХ ССЫЛОК:\n";
echo "• Мастер и Маргарита:\n";
echo "  https://img4.labirint.ru/rc/68f0b239bb7d520a65dc69a178af73a5/363x561q80/books59/588418/cover.jpg?1563522609\n\n";
echo "• 1984:\n";
echo "  https://cv1.litres.ru/pub/c/cover_415/60526973.jpg\n\n";
echo "• Жамийла:\n";
echo "  https://www.litres.ru/pic/300x444/6748079_6748079.jpg\n\n";

echo "============================================\n";