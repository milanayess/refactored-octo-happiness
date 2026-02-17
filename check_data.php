<?php
// check_data.php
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

// Важно: установить Capsule как глобальный и загрузить Eloquent
$capsule->setAsGlobal();
$capsule->bootEloquent();

echo "📊 ПРОВЕРКА ДАННЫХ В БАЗЕ\n";
echo "=========================\n\n";

try {
    // Проверяем подключение
    $capsule->getConnection()->getPdo();
    echo "✅ Подключение к базе данных успешно!\n\n";
    
    // Книги
    $booksCount = Capsule::table('books')->count();
    echo "📚 Книг в базе: $booksCount\n";
    
    if ($booksCount > 0) {
        $books = Capsule::table('books')->get();
        foreach ($books as $book) {
            echo "\n  Книга #$book->id: $book->title\n";
            echo "  Автор: $book->author\n";
            echo "  Рейтинг: $book->rating ⭐\n";
            echo "  Рецензий: $book->reviews_count\n";
        }
    } else {
        echo "⚠️  Книг пока нет. Нужно добавить через сидер.\n";
    }
    
    // Рецензии
    $reviewsCount = Capsule::table('reviews')->count();
    echo "\n\n💬 Рецензий в базе: $reviewsCount\n";
    
    if ($reviewsCount > 0) {
        $reviews = Capsule::table('reviews')->limit(3)->get();
        foreach ($reviews as $review) {
            echo "\n  Рецензия от: $review->author_name\n";
            echo "  Оценка: " . str_repeat('⭐', $review->rating) . "\n";
            echo "  Текст: " . substr($review->content, 0, 50) . "...\n";
        }
    } else {
        echo "⚠️  Рецензий пока нет.\n";
    }
    
    echo "\n✅ Проверка завершена!\n";
    
} catch (Exception $e) {
    echo "❌ Ошибка: " . $e->getMessage() . "\n";
}