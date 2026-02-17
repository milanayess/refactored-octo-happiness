@extends('layouts.app')

@section('title', $book->title . ' - BookLib')

@section('content')
<!-- Хлебные крошки -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
        <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Книги</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($book->title, 30) }}</li>
    </ol>
</nav>

<!-- Информация о книге -->
<div class="row mb-5">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <!-- РЕАЛЬНАЯ ОБЛОЖКА КНИГИ -->
            @if($book->cover_url)
                <div class="book-cover-real">
                    <img src="{{ $book->cover_url }}" 
                         alt="{{ $book->title }}"
                         class="img-fluid"
                         style="width: 100%; height: 350px; object-fit: cover; border-radius: 8px 8px 0 0;">
                </div>
            @else
                <!-- Если нет обложки - показываем простой блок -->
                <div class="text-center py-5 bg-light" style="height: 350px; border-radius: 8px 8px 0 0;">
                    <i class="fas fa-book fa-5x text-muted mb-3"></i>
                    <p class="text-muted">Обложка не загружена</p>
                </div>
            @endif
            
            <div class="card-body text-center">
                <div class="rating-stars mb-3 fs-4">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($book->rating))
                            <i class="fas fa-star text-warning"></i>
                        @elseif($i == ceil($book->rating) && fmod($book->rating, 1) >= 0.5)
                            <i class="fas fa-star-half-alt text-warning"></i>
                        @else
                            <i class="far fa-star text-warning"></i>
                        @endif
                    @endfor
                </div>
                <h3 class="text-primary mb-3">{{ number_format($book->rating, 1) }}/5.0</h3>
                
                <!-- Кнопка "Хочу прочитать" (ПЕРЕНЕСЕНА СЮДА) -->
                @auth
                    @php
                        $userBook = Auth::user()->books()->where('book_id', $book->id)->first();
                    @endphp
                    
                    <div class="mt-2 mb-3">
                        @if($userBook)
                            <div class="btn-group w-100">
                                <button type="button" class="btn btn-outline-success dropdown-toggle" 
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-check me-1"></i>
                                    @if($userBook->pivot->status == 'wishlist') Хочу прочитать
                                    @elseif($userBook->pivot->status == 'reading') Читаю
                                    @else Прочитано
                                    @endif
                                </button>
                                <ul class="dropdown-menu w-100">
                                    <li>
                                        <form method="POST" action="{{ route('books.update-status', $book) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="wishlist">
                                            <button type="submit" class="dropdown-item">Хочу прочитать</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('books.update-status', $book) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="reading">
                                            <button type="submit" class="dropdown-item">Читаю</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('books.update-status', $book) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="read">
                                            <button type="submit" class="dropdown-item">Прочитано</button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('books.remove-status', $book) }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">Удалить из списка</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <form method="POST" action="{{ route('books.add-to-wishlist', $book) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-success w-100">
                                    <i class="fas fa-bookmark me-1"></i>Хочу прочитать
                                </button>
                            </form>
                        @endif
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-success w-100 mt-2 mb-3">
                        <i class="fas fa-bookmark me-1"></i>Войдите, чтобы добавить в список
                    </a>
                @endauth
                
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
                        <i class="fas fa-plus me-2"></i>Добавить рецензию
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h1 class="card-title mb-2">{{ $book->title }}</h1>
                        <h4 class="text-muted mb-4">
                            <i class="fas fa-user-edit me-2"></i>{{ $book->author }}
                        </h4>
                    </div>
                    <div>
                        <span class="badge bg-primary fs-6 px-3 py-2">{{ $book->genre }}</span>
                        @if($book->year)
                            <div class="text-muted mt-2">
                                <i class="far fa-calendar me-1"></i>{{ $book->year }} год
                            </div>
                        @endif
                    </div>
                </div>
                
                @if($book->description)
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-align-left me-2"></i>Описание
                        </h5>
                        <p class="card-text" style="white-space: pre-line;">{{ $book->description }}</p>
                    </div>
                @endif
                
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-light rounded">
                            <div class="fs-2 text-primary">{{ number_format($book->rating, 1) }}</div>
                            <div class="text-muted">Рейтинг</div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-light rounded">
                            <div class="fs-2 text-success">{{ $book->reviews_count }}</div>
                            <div class="text-muted">Рецензий</div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-light rounded">
                            <div class="fs-2 text-warning">{{ $book->year ?? '—' }}</div>
                            <div class="text-muted">Год издания</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Рецензии -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-comments me-2"></i>Рецензии
            <span class="badge bg-secondary">{{ $book->reviews_count }}</span>
        </h2>
        
        @if($book->reviews->count() > 0)
            @foreach($book->reviews as $review)
            <div class="card mb-3 review-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title mb-1">
                            <i class="fas fa-user me-1"></i>
{{ $review->author_name }}
                            </h5>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>{{ $review->created_at->format('d.m.Y H:i') }}
                            </small>
                        </div>
                        <div class="rating-stars">
                            @for($i = 1; $i <= $review->rating; $i++)
                                <i class="fas fa-star text-warning"></i>
                            @endfor
                        </div>
                    </div>
                    
                    <p class="card-text" style="white-space: pre-line;">{{ $review->content }}</p>
                    
                    @auth
                        @if($review->user_id == Auth::id())
                            <div class="text-end mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-check-circle text-success me-1"></i>Ваша рецензия
                                </small>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
            @endforeach
        @else
            <div class="text-center py-5">
                <i class="fas fa-comment-slash fa-4x text-muted mb-4"></i>
                <h3 class="mb-3">Рецензий пока нет</h3>
                <p class="text-muted mb-4">Будьте первым, кто оставит отзыв об этой книге!</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
                    <i class="fas fa-plus me-2"></i>Написать рецензию
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Модальное окно для добавления рецензии -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('books.addReview', $book->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Добавить рецензию
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @auth
                        <input type="hidden" name="author_name" value="{{ Auth::user()->name }}">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Вы пишете рецензию как <strong>{{ Auth::user()->name }}</strong>
                        </div>
                    @else
                        <div class="mb-3">
                            <label for="author_name" class="form-label">Ваше имя *</label>
                            <input type="text" class="form-control" id="author_name" name="author_name" 
                                   placeholder="Как к вам обращаться?" required>
                        </div>
                    @endauth
                    
                    <div class="mb-3">
                        <label class="form-label">Ваша оценка *</label>
                        <div class="rating-input mb-3">
                            <div class="d-flex justify-content-center fs-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="far fa-star rating-star me-2" data-rating="{{ $i }}" 
                                       style="cursor: pointer; color: #ffc107;"></i>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="rating" value="5" required>
                            <div class="text-center text-muted mt-2" id="rating-text">Отлично (5/5)</div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Текст рецензии *</label>
                        <textarea class="form-control" id="content" name="content" 
                                  rows="6" placeholder="Поделитесь вашим мнением о книге..." 
                                  minlength="10" maxlength="2000" required></textarea>
                        <div class="form-text">
                            Минимум 10 символов, максимум 2000 символов
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Опубликовать
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Рейтинг звездочками
    const stars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('rating');
    const ratingText = document.getElementById('rating-text');
    
    const ratingTexts = {
        1: 'Ужасно (1/5)',
        2: 'Плохо (2/5)',
        3: 'Нормально (3/5)',
        4: 'Хорошо (4/5)',
        5: 'Отлично (5/5)'
    };
    
    if (stars.length > 0) {
        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                ratingInput.value = rating;
                ratingText.textContent = ratingTexts[rating];
                
                stars.forEach((s, index) => {
                    if (index < rating) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });
        });
        
        // Подсветка звезд при наведении
        stars.forEach(star => {
            star.addEventListener('mouseenter', function() {
                const rating = this.getAttribute('data-rating');
                stars.forEach((s, index) => {
                    if (index < rating) {
                        s.style.opacity = '1';
                    } else {
                        s.style.opacity = '0.5';
                    }
                });
            });
            
            star.addEventListener('mouseleave', function() {
                const currentRating = ratingInput.value;
                stars.forEach((s, index) => {
                    s.style.opacity = '1';
                    if (index < currentRating) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });
        });
    }
});
</script>
@endsection