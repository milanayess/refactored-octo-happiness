@extends('layouts.app')

@section('title', 'Мой профиль - BookLib')

@section('content')
<div class="container py-4">
    <!-- Заголовок -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5 fw-bold">
                <i class="fas fa-user-circle text-primary me-2"></i>
                Мой профиль
            </h1>
            <p class="text-muted">Добро пожаловать, {{ $user->name }}!</p>
        </div>
    </div>
    
    <!-- Табы -->
    <ul class="nav nav-tabs mb-4" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" 
                    data-bs-target="#profile" type="button" role="tab">
                <i class="fas fa-id-card me-2"></i>Профиль
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="wishlist-tab" data-bs-toggle="tab" 
                    data-bs-target="#wishlist" type="button" role="tab">
                <i class="fas fa-bookmark me-2"></i>Хочу прочитать ({{ $wishlist->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="reading-tab" data-bs-toggle="tab" 
                    data-bs-target="#reading" type="button" role="tab">
                <i class="fas fa-book-open me-2"></i>Читаю ({{ $reading->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="read-tab" data-bs-toggle="tab" 
                    data-bs-target="#read" type="button" role="tab">
                <i class="fas fa-check-circle me-2"></i>Прочитано ({{ $read->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" 
                    data-bs-target="#reviews" type="button" role="tab">
                <i class="fas fa-comment me-2"></i>Мои рецензии ({{ $reviews->count() }})
            </button>
        </li>
    </ul>
    
    <!-- Содержимое табов -->
    <div class="tab-content">
        <!-- Профиль -->
        <div class="tab-pane fade show active" id="profile" role="tabpanel">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                <i class="fas fa-user-circle fa-5x text-primary"></i>
                            </div>
                            <h3>{{ $user->name }}</h3>
                            <p class="text-muted">{{ $user->email }}</p>
                            <p class="text-muted small">
                                <i class="far fa-calendar-alt me-1"></i>
                                Зарегистрирован: {{ $user->created_at->format('d.m.Y') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Редактировать профиль</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('profile.update') }}">
                                @csrf
                                
                                <div class="mb-3">
                                    <label for="name" class="form-label">Имя</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Сохранить изменения
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Хочу прочитать -->
        <div class="tab-pane fade" id="wishlist" role="tabpanel">
            @if($wishlist->count() > 0)
                <div class="row">
                    @foreach($wishlist as $book)
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                @if($book->cover_url)
                                    <img src="{{ $book->cover_url }}" class="card-img-top" 
                                         style="height: 200px; object-fit: cover;">
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title">{{ $book->title }}</h6>
                                    <p class="small text-muted">{{ $book->author }}</p>
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary w-100">
                                        Подробнее
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-bookmark fa-4x text-muted mb-3"></i>
                    <h5>У вас пока нет книг в списке "Хочу прочитать"</h5>
                    <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">
                        Перейти к каталогу
                    </a>
                </div>
            @endif
        </div>
        
        <!-- Читаю -->
        <div class="tab-pane fade" id="reading" role="tabpanel">
            @if($reading->count() > 0)
                <div class="row">
                    @foreach($reading as $book)
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                @if($book->cover_url)
                                    <img src="{{ $book->cover_url }}" class="card-img-top" 
                                         style="height: 200px; object-fit: cover;">
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title">{{ $book->title }}</h6>
                                    <p class="small text-muted">{{ $book->author }}</p>
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary w-100">
                                        Подробнее
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                    <h5>Вы сейчас ничего не читаете</h5>
                    <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">
                        Выбрать книгу
                    </a>
                </div>
            @endif
        </div>
        
        <!-- Прочитано -->
        <div class="tab-pane fade" id="read" role="tabpanel">
            @if($read->count() > 0)
                <div class="row">
                    @foreach($read as $book)
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                @if($book->cover_url)
                                    <img src="{{ $book->cover_url }}" class="card-img-top" 
                                         style="height: 200px; object-fit: cover;">
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title">{{ $book->title }}</h6>
                                    <p class="small text-muted">{{ $book->author }}</p>
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary w-100">
                                        Подробнее
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-4x text-muted mb-3"></i>
                    <h5>Вы еще не прочитали ни одной книги</h5>
                    <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">
                        Начать читать
                    </a>
                </div>
            @endif
        </div>
        
        <!-- Мои рецензии -->
        <div class="tab-pane fade" id="reviews" role="tabpanel">
            @if($reviews->count() > 0)
                @foreach($reviews as $review)
                    <div class="card mb-3 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="card-title">
                                    <a href="{{ route('books.show', $review->book) }}" class="text-decoration-none">
                                        {{ $review->book->title }}
                                    </a>
                                </h5>
                                <div class="rating-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-warning"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <p class="card-text">{{ $review->content }}</p>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                {{ $review->created_at->format('d.m.Y H:i') }}
                            </small>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-5">
                    <i class="fas fa-comment-slash fa-4x text-muted mb-3"></i>
                    <h5>У вас пока нет рецензий</h5>
                    <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">
                        Написать рецензию
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection