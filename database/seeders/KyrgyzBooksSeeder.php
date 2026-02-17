<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KyrgyzBooksSeeder extends Seeder
{
    public function run()
    {
        echo "Добавление книг кыргызских писателей...\n";
        
        $books = [
            [
                'title' => 'Беги, кулпунай',
                'author' => 'Тологон Касымбеков',
                'description' => 'Исторический роман о судьбе кыргызского народа в переломные моменты истории.',
                'year' => 1987,
                'genre' => 'Исторический роман',
                'rating' => 4.8,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Кылым карытар бир күн',
                'author' => 'Тологон Касымбеков',
                'description' => 'Монументальный роман-эпопея о жизни кыргызского народа.',
                'year' => 1986,
                'genre' => 'Роман-эпопея',
                'rating' => 4.9,
                'reviews_count' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Сынган кылыч',
                'author' => 'Тологон Касымбеков',
                'description' => 'Роман о трагических событиях в истории кыргызов.',
                'year' => 1973,
                'genre' => 'Исторический роман',
                'rating' => 4.7,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Жамийла',
                'author' => 'Чыңгыз Айтматов',
                'description' => 'Поэтическая повесть о первой любви в суровых условиях военного времени.',
                'year' => 1958,
                'genre' => 'Повесть',
                'rating' => 4.9,
                'reviews_count' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Белый пароход',
                'author' => 'Чыңгыз Айтматов',
                'description' => 'Повесть о мальчике и его мечтах, столкнувшихся с суровой реальностью.',
                'year' => 1970,
                'genre' => 'Повесть',
                'rating' => 4.8,
                'reviews_count' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'И дольше века длится день',
                'author' => 'Чыңгыз Айтматов',
                'description' => 'Роман, поднимающий философские вопросы о времени, памяти и человеческой судьбе.',
                'year' => 1980,
                'genre' => 'Философский роман',
                'rating' => 4.9,
                'reviews_count' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Плаха',
                'author' => 'Чыңгыз Айтматов',
                'description' => 'Роман о трагическом противостоянии человека и природы, добра и зла.',
                'year' => 1986,
                'genre' => 'Роман',
                'rating' => 4.8,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Когда падают горы',
                'author' => 'Чыңгыз Айтматов',
                'description' => 'Последний роман писателя, завершенный его сыном.',
                'year' => 2006,
                'genre' => 'Роман',
                'rating' => 4.7,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Кыямат',
                'author' => 'Казат Акматов',
                'description' => 'Роман о духовных поисках современного человека.',
                'year' => 1994,
                'genre' => 'Философский роман',
                'rating' => 4.6,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ак кеме',
                'author' => 'Казат Акматов',
                'description' => 'Повесть о нравственном выборе и человеческом достоинстве.',
                'year' => 1980,
                'genre' => 'Повесть',
                'rating' => 4.5,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Кыргыздын баатырдык эпосу',
                'author' => 'Сагымбай Орозбаков',
                'description' => 'Эпическое сказание о народном герое Манасе и его подвиге.',
                'year' => 1920,
                'genre' => 'Эпос',
                'rating' => 5.0,
                'reviews_count' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Курманжан датка',
                'author' => 'Кайсын Кулиев',
                'description' => 'Исторический роман о легендарной правительнице алайских кыргызов.',
                'year' => 1991,
                'genre' => 'Исторический роман',
                'rating' => 4.7,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ак сакал',
                'author' => 'Суйундук Токтакунов',
                'description' => 'Сборник рассказов о жизни кыргызского аула.',
                'year' => 1975,
                'genre' => 'Рассказы',
                'rating' => 4.4,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ак-Мөөр',
                'author' => 'Уметалиев Кенеш',
                'description' => 'Поэтический сборник, воспевающий красоту родного края.',
                'year' => 1982,
                'genre' => 'Поэзия',
                'rating' => 4.5,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ала-Тоодон келген адам',
                'author' => 'Шаршен Базарбаев',
                'description' => 'Повесть о простых людях горного края.',
                'year' => 1988,
                'genre' => 'Повесть',
                'rating' => 4.3,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Көк асаба',
                'author' => 'Аалы Токомбаев',
                'description' => 'Роман о коллективизации и изменениях в жизни кыргызского села.',
                'year' => 1963,
                'genre' => 'Социальный роман',
                'rating' => 4.6,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Акындар',
                'author' => 'Токтоболот Абдумомунов',
                'description' => 'Сборник произведений кыргызских акынов.',
                'year' => 1978,
                'genre' => 'Поэзия',
                'rating' => 4.4,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Үмүт',
                'author' => 'Марал Ташыбаева',
                'description' => 'Современный роман о жизни кыргызской женщины.',
                'year' => 2005,
                'genre' => 'Современный роман',
                'rating' => 4.5,
                'reviews_count' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        $addedCount = 0;
        
        foreach ($books as $bookData) {
            // Проверяем, существует ли уже такая книга
            $exists = DB::table('books')
                ->where('title', $bookData['title'])
                ->where('author', $bookData['author'])
                ->exists();
            
            if (!$exists) {
                $bookId = DB::table('books')->insertGetId($bookData);
                $addedCount++;
                
                echo "✅ Добавлена книга: {$bookData['title']} - {$bookData['author']}\n";
                
                // Добавляем 1-2 рецензии для каждой книги
                $reviews = [
                    [
                        'book_id' => $bookId,
                        'author_name' => 'Читатель',
                        'content' => 'Отличная книга! Рекомендую всем, кто интересуется кыргызской литературой.',
                        'rating' => rand(4, 5),
                        'likes' => rand(5, 20),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'book_id' => $bookId,
                        'author_name' => 'Литературный критик',
                        'content' => 'Важное произведение для понимания культуры и истории кыргызского народа.',
                        'rating' => rand(4, 5),
                        'likes' => rand(3, 15),
                        'created_at' => now()->subDays(rand(1, 30)),
                        'updated_at' => now()->subDays(rand(1, 30)),
                    ],
                ];
                
                DB::table('reviews')->insert($reviews);
            } else {
                echo "ℹ️ Книга уже существует: {$bookData['title']}\n";
            }
        }
        
        // Обновляем рейтинги всех книг
        $this->updateAllRatings();
        
        echo "\n✅ Добавлено новых книг: $addedCount\n";
        $totalBooks = DB::table('books')->count();
        $totalReviews = DB::table('reviews')->count();
        echo "📊 Всего книг в базе: $totalBooks\n";
        echo "💬 Всего рецензий: $totalReviews\n";
    }
    
    private function updateAllRatings()
    {
        $books = DB::table('books')->get();
        
        foreach ($books as $book) {
            $reviews = DB::table('reviews')->where('book_id', $book->id)->get();
            
            if ($reviews->count() > 0) {
                $avgRating = $reviews->avg('rating');
                $reviewsCount = $reviews->count();
                
                DB::table('books')
                    ->where('id', $book->id)
                    ->update([
                        'rating' => round($avgRating, 2),
                        'reviews_count' => $reviewsCount,
                        'updated_at' => now()
                    ]);
            }
        }
        
        echo "📈 Обновлены рейтинги всех книг\n";
    }
}