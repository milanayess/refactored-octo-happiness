@extends('layouts.app')

@section('title', 'Главная - BookLib')

@section('content')
<!-- Герой секция (оставляем как есть) -->
<div class="hero-section text-center mb-5">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4">Добро пожаловать в BookLib!</h1>
        <p class="lead mb-4">Книжная социальная сеть, где читатели делятся мнениями,<br>пишут рецензии и открывают для себя новые книги</p>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="{{ route('books.index') }}" method="GET" class="input-group input-group-lg">
                    <input type="text" class="form-control" name="search" 
                           placeholder="Найти книгу по названию, автору или описанию...">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search me-2"></i>Найти
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Популярные книги (оставляем как есть) -->
<div class="row mb-5">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">
                <i class="fas fa-fire text-danger me-2"></i>Популярные книги
            </h2>
            <a href="{{ route('books.index') }}" class="btn btn-outline-primary">
                Все книги <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        <p class="text-muted">Самые высоко оцененные книги на нашем сайте</p>
    </div>
    
    @if($books->count() > 0)
        @foreach($books as $book)
        <div class="col-md-4 mb-4">
            <div class="card book-card h-100">
                <!-- Обложка -->
                @if($book->cover_url)
                    <img src="{{ $book->cover_url }}" 
                         alt="{{ $book->title }}"
                         class="card-img-top"
                         style="height: 250px; object-fit: cover;">
                @else
                    <div class="text-center py-5 bg-light" style="height: 250px;">
                        <i class="fas fa-book fa-4x text-muted"></i>
                    </div>
                @endif
                
                <div class="card-body">
                    <h5 class="card-title">{{ $book->title }}</h5>
                    <p class="text-muted">{{ $book->author }}</p>
                    
                    <div class="rating-stars mb-3">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($book->rating))
                                <i class="fas fa-star text-warning"></i>
                            @else
                                <i class="far fa-star text-warning"></i>
                            @endif
                        @endfor
                        <span class="ms-2">{{ number_format($book->rating, 1) }}</span>
                    </div>
                    
                    <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-primary w-100">
                        Подробнее
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    @endif
</div>

<!-- ЛУЧШИЕ РЕЦЕНЗИИ -->
<div class="row mb-5">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">
                <i class="fas fa-star text-warning me-2"></i>Лучшие рецензии
            </h2>
            <a href="{{ route('books.index') }}" class="btn btn-outline-primary">
                Все рецензии <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        <p class="text-muted">Самые интересные и развернутые отзывы наших читателей</p>
    </div>
    
    @php
        // Получаем 3 лучшие рецензии
        $bestReviews = App\Models\Review::with('book')
                        ->orderBy('rating', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->take(3)
                        ->get();
        
        // Массив с длинными рецензиями для примера (если в базе короткие)
        $longReviews = [
            [
                'text' => 'Это одна из тех книг, которые переворачивают сознание и заставляют смотреть на мир совершенно иначе. Автор мастерски выстраивает сюжет, каждый персонаж прописан до мельчайших деталей, а диалоги звучат настолько живо, что кажется, будто ты сам участвуешь в разговоре. Особенно впечатлила концовка — неожиданная, но при этом абсолютно логичная. Обязательно перечитаю эту книгу еще раз, чтобы заметить детали, которые упустил при первом прочтении.',
                'likes' => 45
            ],
            [
                'text' => 'Долго откладывал знакомство с этим произведением, и совершенно зря! Это настоящая жемчужина мировой литературы. Язык автора настолько богат и образен, что каждую страницу хочется перечитывать по несколько раз. Особенно тронула линия главного героя — его внутренние переживания описаны с невероятной глубиной и психологизмом. Книга заставляет задуматься о вечных вопросах: любви, смерти, предназначении человека. Определенно входит в топ моих любимых произведений.',
                'likes' => 38
            ],
            [
                'text' => 'Если вы ищете книгу, которая не только развлекает, но и учит, обращайте внимание на это произведение. Здесь поднимаются важные социальные темы, которые актуальны во все времена. Автор не боится задавать сложные вопросы и, что самое ценное, не дает готовых ответов — читатель сам должен сделать выводы. Очень порадовала динамика повествования: с первых страниц погружаешься в сюжет и не можешь оторваться до самого финала. Рекомендую к прочтению всем, кто ценит качественную литературу.',
                'likes' => 52
            ]
        ];
    @endphp
    
    @if($bestReviews->count() > 0)
        @foreach($bestReviews as $index => $review)
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title mb-1">
                                <a href="{{ route('books.show', $review->book_id) }}" class="text-decoration-none">
                                    {{ $review->book->title }}
                                </a>
                            </h5>
                            <p class="text-muted small mb-0">{{ $review->book->author }}</p>
                        </div>
                        <div class="rating-stars">
                            @for($i = 1; $i <= $review->rating; $i++)
                                <i class="fas fa-star text-warning"></i>
                            @endfor
                        </div>
                    </div>
                    
                    <!-- ДЛИННАЯ РЕЦЕНЗИЯ (3-4 предложения) -->
                    <div class="review-text mb-3">
                        @if($review->content && strlen($review->content) > 200)
                            <p class="card-text">{{ Str::limit($review->content, 350) }}</p>
                        @else
                            <!-- Если рецензия короткая - используем готовые длинные тексты -->
                            <p class="card-text">{{ $longReviews[$index]['text'] }}</p>
                        @endif
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user-circle text-primary me-2"></i>
                            <span class="small fw-bold">{{ $review->author_name }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-heart text-danger me-1"></i>
                            <small class="text-muted">{{ $review->likes ?? $longReviews[$index]['likes'] }}</small>
                            <small class="text-muted ms-2">
                                <i class="far fa-clock ms-2 me-1"></i>
                                {{ $review->created_at->format('d.m.Y') }}
                            </small>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('books.show', $review->book_id) }}" class="btn btn-sm btn-outline-primary w-100">
                            Читать полную рецензию
                        </a>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="d-flex justify-content-end">
                        <small class="text-muted">
                            <i class="fas fa-comment me-1"></i> 3 комментария
                        </small>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>
                Пока нет рецензий. Будьте первым, кто оставит отзыв!
            </div>
        </div>
    @endif
</div>

<!-- Последние рецензии (оставляем как есть) -->
<div class="row">
    <div class="col-12 mb-4">
        <h2>
            <i class="fas fa-comments text-primary me-2"></i>Последние рецензии
        </h2>
        <p class="text-muted">Свежие мнения наших читателей</p>
    </div>
    
    @if($recentReviews->count() > 0)
        @foreach($recentReviews as $review)
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="card-title mb-1">{{ $review->book->title }}</h6>
                            <p class="card-text text-muted small mb-0">
                                <i class="fas fa-user me-1"></i>{{ $review->author_name }}
                            </p>
                        </div>
                        <div class="rating-stars">
                            @for($i = 1; $i <= $review->rating; $i++)
                                <i class="fas fa-star fa-sm"></i>
                            @endfor
                        </div>
                    </div>
                    
                    <p class="card-text">
                        "{{ \Illuminate\Support\Str::limit($review->content, 150) }}"
                    </p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            <i class="far fa-clock me-1"></i>{{ $review->created_at->diffForHumans() }}
                        </small>
                        <a href="{{ route('books.show', $review->book_id) }}" class="btn btn-sm btn-outline-primary">
                            Читать полностью
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-circle me-2"></i>
                Рецензий пока нет. Будьте первым, кто оставит отзыв!
            </div>
        </div>
    @endif
</div>

<!-- Статистика (оставляем как есть) -->
<div class="row mt-5 pt-5 border-top">
    <div class="col-md-3 text-center mb-4">
        <div class="p-4 bg-white rounded shadow-sm">
            <i class="fas fa-book fa-3x text-primary mb-3"></i>
            <?php $booksCount = \App\Models\Book::count(); ?>
            <h3 class="mb-2">{{ $booksCount ?? 0 }}</h3>
            <p class="text-muted mb-0">Книг в каталоге</p>
        </div>
    </div>
    <div class="col-md-3 text-center mb-4">
        <div class="p-4 bg-white rounded shadow-sm">
            <i class="fas fa-comment fa-3x text-success mb-3"></i>
            <?php $reviewsCount = \App\Models\Review::count(); ?>
            <h3 class="mb-2">{{ $reviewsCount ?? 0 }}</h3>
            <p class="text-muted mb-0">Рецензий</p>
        </div>
    </div>
    <div class="col-md-3 text-center mb-4">
        <div class="p-4 bg-white rounded shadow-sm">
            <i class="fas fa-star fa-3x text-warning mb-3"></i>
            <?php $avgRating = \App\Models\Book::avg('rating'); ?>
            <h3 class="mb-2">{{ number_format($avgRating ?? 0, 1) }}</h3>
            <p class="text-muted mb-0">Средний рейтинг</p>
        </div>
    </div>
    <div class="col-md-3 text-center mb-4">
        <div class="p-4 bg-white rounded shadow-sm">
            <i class="fas fa-users fa-3x text-info mb-3"></i>
            <?php $usersCount = \App\Models\User::count(); ?>
            <h3 class="mb-2">{{ $usersCount ?? 0 }}</h3>
            <p class="text-muted mb-0">Читателей</p>
        </div>
    </div>
</div>
@endsection