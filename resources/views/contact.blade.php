@extends('layouts.app')

@section('title', 'Связаться с нами - BookLib')

@section('content')
<div class="container py-5">
    <!-- Заголовок -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Связаться с нами</h1>
        <p class="lead text-muted">Мы всегда рады слышать ваши отзывы, предложения и вопросы</p>
        <div class="w-25 mx-auto border-bottom border-primary opacity-50" style="height: 3px;"></div>
    </div>

    <div class="row">
        <!-- Левая колонка - контакты и соцсети -->
        <div class="col-lg-5 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h3 class="mb-4">
                        <i class="fas fa-address-card text-primary me-2"></i>
                        Наши контакты
                    </h3>
                    
                    <!-- Email -->
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-envelope text-primary fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Email</h5>
                            <p class="mb-1">
                                <a href="mailto:info@booklib.com" class="text-decoration-none">
                                    info@booklib.com
                                </a>
                            </p>
                            <p class="text-muted small">По общим вопросам</p>
                            
                            <p class="mb-1">
                                <a href="mailto:support@booklib.com" class="text-decoration-none">
                                    support@booklib.com
                                </a>
                            </p>
                            <p class="text-muted small">Техническая поддержка</p>
                        </div>
                    </div>
                    
                    <!-- Социальные сети -->
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-share-alt text-primary fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Мы в соцсетях</h5>
                            <div class="d-flex gap-3 mt-2">
                                <a href="#" class="btn btn-outline-primary btn-lg rounded-circle">
                                    <i class="fab fa-telegram-plane"></i>
                                </a>
                                <a href="#" class="btn btn-outline-primary btn-lg rounded-circle">
                                    <i class="fab fa-vk"></i>
                                </a>
                                <a href="#" class="btn btn-outline-primary btn-lg rounded-circle">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="btn btn-outline-primary btn-lg rounded-circle">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </div>
                            <p class="text-muted small mt-3">
                                Подписывайтесь, чтобы следить за новостями и новинками
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Правая колонка - форма обратной связи -->
        <div class="col-lg-7 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="mb-4">
                        <i class="fas fa-paper-plane text-primary me-2"></i>
                        Написать нам
                    </h3>
                    
                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        
                        <div class="row g-3">
                            <!-- Имя -->
                            <div class="col-md-6">
                                <label for="name" class="form-label">Ваше имя *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Тема -->
                            <div class="col-12">
                                <label for="subject" class="form-label">Тема обращения *</label>
                                <select class="form-select @error('subject') is-invalid @enderror" 
                                        id="subject" name="subject" required>
                                    <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Выберите тему</option>
                                    <option value="question" {{ old('subject') == 'question' ? 'selected' : '' }}>Вопрос о сайте</option>
                                    <option value="bug" {{ old('subject') == 'bug' ? 'selected' : '' }}>Сообщить об ошибке</option>
                                    <option value="suggestion" {{ old('subject') == 'suggestion' ? 'selected' : '' }}>Предложение</option>
                                    <option value="partnership" {{ old('subject') == 'partnership' ? 'selected' : '' }}>Сотрудничество</option>
                                    <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Другое</option>
                                </select>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Сообщение -->
                            <div class="col-12">
                                <label for="message" class="form-label">Сообщение *</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" 
                                          id="message" name="message" rows="6" 
                                          placeholder="Напишите ваш вопрос, отзыв или предложение..." 
                                          required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Отзыв о сайте (чекбокс) -->
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_review" name="is_review" value="1">
                                    <label class="form-check-label" for="is_review">
                                        Это отзыв о сайте
                                    </label>
                                    <div class="form-text text-muted small">
                                        Отметьте, если хотите оставить отзыв о работе BookLib
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Кнопка отправки -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Отправить сообщение
                                </button>
                            </div>
                            
                            <!-- Примечание -->
                            <div class="col-12">
                                <p class="text-muted small mt-3">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Нажимая "Отправить сообщение", вы соглашаетесь на обработку персональных данных.
                                    Мы ответим вам в ближайшее время.
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Дополнительная информация -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="bg-light p-4 rounded-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4>
                            <i class="fas fa-clock text-primary me-2"></i>
                            Время ответа
                        </h4>
                        <p class="mb-md-0">
                            Мы стараемся отвечать на все сообщения в течение 24 часов в будние дни. 
                            Если ваш вопрос срочный, напишите нам в Telegram или Instagram.
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <img src="https://cdn-icons-png.flaticon.com/512/324/324191.png" 
                             alt="Support" 
                             style="height: 60px; opacity: 0.7;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection