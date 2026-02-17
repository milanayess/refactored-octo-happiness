@extends('layouts.app')

@section('title', 'Все книги - BookLib')

@section('content')
<!-- Заголовок и фильтры -->
<div class="row mb-5">
    <div class="col-12">
        <h1 class="mb-3">
            <i class="fas fa-books me-2"></i>Каталог книг
        </h1>
        
        <!-- Форма поиска и фильтров -->
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('books.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Поиск по названию, автору или описанию..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="genre">
                                <option value="">Все жанры</option>
                                <option value="Роман" {{ request('genre') == 'Роман' ? 'selected' : '' }}>Романы</option>
                                <option value="Фантастика" {{ request('genre') == 'Фантастика' ? 'selected' : '' }}>Фантастика</option>
                                <option value="Детектив" {{ request('genre') == 'Детектив' ? 'selected' : '' }}>Детективы</option>
                                <option value="Фэнтези" {{ request('genre') == 'Фэнтези' ? 'selected' : '' }}>Фэнтези</option>
                                <option value="Антиутопия" {{ request('genre') == 'Антиутопия' ? 'selected' : '' }}>Антиутопия</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-filter me-1"></i>Применить фильтры
                            </button>
                            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Сбросить
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Статистика поиска -->
        @if(request('search') || request('genre'))
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                @if(request('search') && request('genre'))
                    Поиск: "{{ request('search') }}", Жанр: {{ request('genre') }}
                @elseif(request('search'))
                    Результаты поиска по запросу: "{{ request('search') }}"
                @elseif(request('genre'))
                    Книги жанра: {{ request('genre') }}
                @endif
            </div>
        @endif
    </div>
</div>

<!-- Список книг -->
<div class="row">
    @if($books->count() > 0)
        @foreach($books as $book)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card book-card h-100">
                <!-- РЕАЛЬНАЯ ОБЛОЖКА КНИГИ -->
                @if($book->cover_url)
                    <div class="book-cover-real">
                        <img src="{{ $book->cover_url }}" 
                             alt="{{ $book->title }}"
                             class="img-fluid"
                             style="height: 250px; width: 100%; object-fit: cover; border-radius: 8px 8px 0 0;">
                    </div>
                @else
                    <!-- Если нет обложки - показываем простой блок -->
                    <div class="text-center py-5 bg-light" style="height: 250px; border-radius: 8px 8px 0 0;">
                        <i class="fas fa-book fa-4x text-muted mb-3"></i>
                        <p class="text-muted small">Обложка не загружена</p>
                    </div>
                @endif
                
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title">{{ Str::limit($book->title, 40) }}</h6>
                    <p class="card-text text-muted small mb-2">
                        <i class="fas fa-user-edit me-1"></i>{{ $book->author }}
                    </p>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-primary">{{ $book->genre }}</span>
                        <div class="rating-stars small">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($book->rating))
                                    <i class="fas fa-star text-warning"></i>
                                @else
                                    <i class="far fa-star text-warning"></i>
                                @endif
                            @endfor
                            <small class="ms-1">{{ number_format($book->rating, 1) }}</small>
                        </div>
                    </div>
                    
                    <div class="mt-auto">
                        <a href="{{ route('books.show', $book->id) }}" 
                           class="btn btn-sm btn-outline-primary w-100">
                            <i class="fas fa-eye me-1"></i>Подробнее
                        </a>
                    </div>
                </div>
                <div class="card-footer bg-transparent py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            @if($book->year)
                                <i class="far fa-calendar me-1"></i>{{ $book->year }}
                            @else
                                <i class="fas fa-tag me-1"></i>{{ $book->genre }}
                            @endif
                        </small>
                        <small class="text-muted">
                            <i class="far fa-comment me-1"></i>{{ $book->reviews_count }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                <h3 class="mb-3">Книги не найдены</h3>
                <p class="text-muted mb-4">
                    @if(request('search') || request('genre'))
                        Попробуйте изменить параметры поиска
                    @else
                        В базе данных пока нет книг
                    @endif
                </p>
                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    <i class="fas fa-redo me-1"></i>Показать все книги
                </a>
            </div>
        </div>
    @endif
</div>

<!-- Пагинация -->
@if($books->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <!-- Простая пагинация -->
        @if($books->hasPages())
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Показано {{ $books->count() }} из {{ $books->total() }} книг
            </div>
            <div>
                @if($books->currentPage() > 1)
                    <a href="{{ $books->previousPageUrl() }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-chevron-left me-1"></i>Назад
                    </a>
                @endif
                
                @if($books->hasMorePages())
                    <a href="{{ $books->nextPageUrl() }}" class="btn btn-outline-primary btn-sm ms-2">
                        Вперед <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                @endif
            </div>
        </div>
        @else
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Показано {{ $books->count() }} книг
        </div>
        @endif
    </div>
</div>
@endif
@endsection