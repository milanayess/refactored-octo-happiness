@extends('layouts.app')

@section('title', 'Регистрация - BookLib')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>Регистрация
                    </h3>
                </div>
                
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <!-- Имя -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-user text-primary me-1"></i>Имя
                            </label>
                            <input id="name" type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   name="name" value="{{ old('name') }}" required autofocus
                                   placeholder="Введите ваше имя">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        
                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope text-primary me-1"></i>Email
                            </label>
                            <input id="email" type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required
                                   placeholder="example@mail.com">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        
                        <!-- Пароль -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock text-primary me-1"></i>Пароль
                            </label>
                            <input id="password" type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   name="password" required
                                   placeholder="Минимум 8 символов">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        
                        <!-- Подтверждение пароля -->
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label">
                                <i class="fas fa-lock text-primary me-1"></i>Подтвердите пароль
                            </label>
                            <input id="password-confirm" type="password" 
                                   class="form-control" 
                                   name="password_confirmation" required
                                   placeholder="Повторите пароль">
                        </div>
                        
                        <!-- Кнопка -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Зарегистрироваться
                            </button>
                        </div>
                        
                        <!-- Ссылка на вход -->
                        <div class="text-center mt-4">
                            <p class="mb-0">
                                Уже есть аккаунт? 
                                <a href="{{ route('login') }}" class="text-primary fw-bold">
                                    Войти <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer bg-light text-center py-3">
                    <small class="text-muted">
                        <i class="fas fa-book me-1"></i>BookLib - книжная социальная сеть
                    </small>
                </div>
            </div>
            
            <!-- Преимущества -->
            <div class="row mt-4 g-3">
                <div class="col-4 text-center">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <i class="fas fa-bookmark fa-2x text-primary mb-2"></i>
                        <small class="d-block">Сохраняйте книги</small>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <i class="fas fa-star fa-2x text-warning mb-2"></i>
                        <small class="d-block">Оценивайте</small>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="p-3 bg-white rounded shadow-sm">
                        <i class="fas fa-comment fa-2x text-success mb-2"></i>
                        <small class="d-block">Пишите рецензии</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection