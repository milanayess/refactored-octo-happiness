<?php
// check_books_simple.php
$host = '127.0.0.1';
$dbname = 'booklib';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "📊 ДАННЫЕ В БАЗЕ:\n\n";
    
    // Книги
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM books");
    $booksCount = $stmt->fetchColumn();
    echo "📚 Книг: $booksCount\n";
    
    if ($booksCount > 0) {
        $books = $pdo->query("SELECT * FROM books")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($books as $book) {
            echo "\n  Книга #{$book['id']}: {$book['title']}\n";
            echo "  Автор: {$book['author']}\n";
            echo "  Рейтинг: {$book['rating']}\n";
        }
    }
    
    // Рецензии
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM reviews");
    $reviewsCount = $stmt->fetchColumn();
    echo "\n💬 Рецензий: $reviewsCount\n";
    
} catch (PDOException $e) {
    echo "❌ Ошибка: " . $e->getMessage() . "\n";
}