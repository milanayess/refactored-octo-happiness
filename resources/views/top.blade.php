@extends('layouts.app')

@section('title', 'Топ-10 книг - BookLib')

@section('content')
<div class="row mb-5">
    <div class="col-12 text-center">
        <h1 class="display-4 mb-3">
            <i class="fas fa-trophy text-warning me-3"></i>Топ-10 книг
        </h1>
        <p class="lead text-muted">Лучшие книги по оценкам наших читателей</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card sticky-top" style="top: 90px;">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-filter me-2"></i>Фильтры
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Жанры</label>
                    <div class="list-group">
                        <a href="{{ route('top') }}" class="list-group-item list-group-item-action {{ !request('genre') ? 'active' : '' }}">
                            Все жанры
                        </a>
                        <a href="{{ route('top') }}?genre=Роман" class="list-group-item list-group-item-action {{ request('genre') == 'Роман' ? 'active' : '' }}">
                            Романы
                        </a>
                        <a href="{{ route('top') }}?genre=Фантастика" class="list-group-item list-group-item-action {{ request('genre') == 'Фантастика' ? 'active' : '' }}">
                            Фантастика
                        </a>
                        <a href="{{ route('top') }}?genre=Детектив" class="list-group-item list-group-item-action {{ request('genre') == 'Детектив' ? 'active' : '' }}">
                            Детективы
                        </a>
                        <a href="{{ route('top') }}?genre=Фэнтези" class="list-group-item list-group-item-action {{ request('genre') == 'Фэнтези' ? 'active' : '' }}">
                            Фэнтези
                        </a>
                        <a href="{{ route('top') }}?genre=Повесть" class="list-group-item list-group-item-action {{ request('genre') == 'Повесть' ? 'active' : '' }}">
                            Повести
                        </a>
                        <a href="{{ route('top') }}?genre=Поэзия" class="list-group-item list-group-item-action {{ request('genre') == 'Поэзия' ? 'active' : '' }}">
                            Поэзия
                        </a>
                        <a href="{{ route('top') }}?genre=Антиутопия" class="list-group-item list-group-item-action {{ request('genre') == 'Антиутопия' ? 'active' : '' }}">
                            Антиутопия
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="60">#</th>
                        <th>Книга</th>
                        <th>Автор</th>
                        <th>Жанр</th>
                        <th>Рейтинг</th>
                        <th>Рецензий</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $index => $book)
                    <tr>
                        <td>
                            @if($index < 3)
                                <span class="badge bg-{{ ['warning', 'secondary', 'danger'][$index] }} fs-6">
                                    {{ $index + 1 }}
                                </span>
                            @else
                                <span class="badge bg-light text-dark">
                                    {{ $index + 1 }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('books.show', $book->id) }}" class="text-decoration-none">
                                <strong>{{ $book->title }}</strong>
                            </a>
                        </td>
                        <td>{{ $book->author }}</td>
                        <td>
                            <span class="badge genre-badge">{{ $book->genre }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rating-stars me-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($book->rating))
                                            <i class="fas fa-star fa-xs"></i>
                                        @elseif($i == ceil($book->rating) && fmod($book->rating, 1) >= 0.5)
                                            <i class="fas fa-star-half-alt fa-xs"></i>
                                        @else
                                            <i class="far fa-star fa-xs"></i>
                                        @endif
                                    @endfor
                                </div>
                                <strong>{{ number_format($book->rating, 1) }}</strong>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $book->reviews_count }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                            <h3 class="mb-3">Книги не найдены</h3>
                            <p class="text-muted">Попробуйте выбрать другой жанр</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($books->count() > 0)
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-chart-bar me-2"></i>Статистика топа
                        </h5>
                        <div class="mb-2">
                            <small class="text-muted">Средний рейтинг:</small>
                            <div class="fw-bold">{{ number_format($books->avg('rating'), 1) }}/5.0</div>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Всего рецензий:</small>
                            <div class="fw-bold">{{ $books->sum('reviews_count') }}</div>
                        </div>
                        <div>
                            <small class="text-muted">Книг в топе:</small>
                            <div class="fw-bold">{{ $books->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection