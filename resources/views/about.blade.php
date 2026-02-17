@extends('layouts.app')

@section('title', 'О проекте BookLib')

@section('content')
<div class="container py-5">
    <!-- Заголовок -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">О проекте BookLib</h1>
        <p class="lead text-muted">Книжная социальная сеть для настоящих читателей</p>
        <div class="w-25 mx-auto border-bottom border-primary opacity-50" style="height: 3px;"></div>
    </div>

    <!-- Что такое BookLib -->
    <div class="row mb-5 align-items-center">
        <div class="col-lg-8">
            <h2 class="mb-4">
                <i class="fas fa-question-circle text-primary me-2"></i>
                Что такое BookLib?
            </h2>
            <p class="fs-5 mb-4">
                <strong>BookLib</strong> — это книжная социальная сеть, созданная для тех, кто не представляет своей жизни без чтения. Здесь читатели со всего мира могут делиться впечатлениями о прочитанных книгах, открывать для себя новые произведения и находить единомышленников.
            </p>
            
            <div class="row mt-4 g-4">
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-bookmark text-primary fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Личная библиотека</h5>
                            <p class="text-muted">Добавляйте книги в список "Хочу прочитать", отмечайте прочитанное и возвращайтесь к любимым произведениям.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-star text-primary fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Оценки и рецензии</h5>
                            <p class="text-muted">Делитесь мнением, ставьте оценки, пишите развернутые рецензии и помогайте другим делать выбор.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-search text-primary fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Открывайте новое</h5>
                            <p class="text-muted">Изучайте каталог, находите книги по жанрам, авторам или названиям, следите за рейтингами.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-users text-primary fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Сообщество</h5>
                            <p class="text-muted">Узнавайте, что читают друзья, какие книги сейчас популярны, и общайтесь с единомышленниками.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="bg-light p-4 rounded-4 shadow-sm">
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" 
                     alt="Books" class="img-fluid rounded-3 mb-3">
                <p class="text-muted fst-italic text-center mb-0">«Книга — это подарок, который можно открывать снова и снова»</p>
            </div>
        </div>
    </div>

    <!-- Наша миссия -->
    <div class="bg-primary bg-opacity-10 p-5 rounded-4 mb-5">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="mb-4">
                    <i class="fas fa-bullseye text-primary me-2"></i>
                    Наша миссия
                </h2>
                <p class="fs-5">Мы хотим сделать чтение доступным, увлекательным и социальным. BookLib создан, чтобы помогать людям находить «свои» книги, сохранять историю чтения и создавать сообщество, где ценится умный и вдумчивый разговор о литературе.</p>
            </div>
        </div>
    </div>

    <!-- Возможности сайта -->
    <h2 class="text-center mb-5">
        <i class="fas fa-cogs text-primary me-2"></i>
        Возможности сайта
    </h2>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-4">
                        <i class="fas fa-book text-primary fa-3x"></i>
                    </div>
                    <h4>Каталог книг</h4>
                    <p class="text-muted">В нашей базе — тысячи произведений: от классики до современных бестселлеров. Каждая книга сопровождается подробным описанием и информацией об авторе.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-4">
                        <i class="fas fa-star text-primary fa-3x"></i>
                    </div>
                    <h4>Система оценок</h4>
                    <p class="text-muted">Пользователи могут ставить оценку любой книге и оставлять рецензии. Это формирует объективный рейтинг и дает возможность узнать разные точки зрения.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-4">
                        <i class="fas fa-trophy text-primary fa-3x"></i>
                    </div>
                    <h4>Топ-10 книг</h4>
                    <p class="text-muted">Лучшие книги по версии читателей BookLib. Рейтинг обновляется автоматически на основе всех выставленных оценок.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-4">
                        <i class="fas fa-search text-primary fa-3x"></i>
                    </div>
                    <h4>Умный поиск</h4>
                    <p class="text-muted">Искать книги можно по названию, автору, описанию или жанру. Удобные фильтры позволяют быстро найти то, что хочется прочитать.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-4">
                        <i class="fas fa-list text-primary fa-3x"></i>
                    </div>
                    <h4>Личные списки</h4>
                    <p class="text-muted">Каждый пользователь может формировать собственные подборки: «Хочу прочитать», «Читаю сейчас», «Прочитано». Всё просто и удобно.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-4">
                        <i class="fas fa-comments text-primary fa-3x"></i>
                    </div>
                    <h4>Живое общение</h4>
                    <p class="text-muted">Под каждой книгой — раздел с рецензиями. Это место, где можно обсудить сюжет, поделиться впечатлениями или поспорить о главном герое.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Почему выбирают -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-5">
                <i class="fas fa-heart text-primary me-2"></i>
                Почему выбирают BookLib?
            </h2>
        </div>
        <div class="col-md-3 text-center mb-4">
            <div class="p-4">
                <i class="fas fa-smile text-primary fa-3x mb-3"></i>
                <h5>Простота и удобство</h5>
                <p class="text-muted">Интуитивно понятный интерфейс, который не отвлекает от главного</p>
            </div>
        </div>
        <div class="col-md-3 text-center mb-4">
            <div class="p-4">
                <i class="fas fa-check-circle text-primary fa-3x mb-3"></i>
                <h5>Достоверность</h5>
                <p class="text-muted">Рейтинги формируются только на основе реальных оценок читателей</p>
            </div>
        </div>
        <div class="col-md-3 text-center mb-4">
            <div class="p-4">
                <i class="fas fa-users text-primary fa-3x mb-3"></i>
                <h5>Сообщество</h5>
                <p class="text-muted">Мы не просто каталог, мы — место встречи людей, которые любят книги</p>
            </div>
        </div>
        <div class="col-md-3 text-center mb-4">
            <div class="p-4">
                <i class="fas fa-mobile-alt text-primary fa-3x mb-3"></i>
                <h5>Адаптивность</h5>
                <p class="text-muted">Сайт одинаково хорошо смотрится на компьютере, планшете или смартфоне</p>
            </div>
        </div>
    </div>

    <!-- Для кого этот сайт -->
    <div class="bg-light p-5 rounded-4 mb-5">
        <h2 class="text-center mb-5">
            <i class="fas fa-user-friends text-primary me-2"></i>
            Для кого этот сайт?
        </h2>
        <div class="row">
            <div class="col-md-6">
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Тем, кто хочет систематизировать свои книги и ничего не забывать</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Тем, кто ищет новые произведения и хочет ориентироваться на мнение других</li>
                </ul>
            </div>
            <div class="col-md-6">
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Тем, кто хочет делиться своими открытиями и обсуждать прочитанное</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Тем, кто просто хочет быть в курсе книжных новинок и тенденций</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Призыв к действию -->
    <div class="text-center py-5">
        <h2 class="mb-4">Присоединяйтесь к BookLib!</h2>
        <p class="fs-5 mb-4">BookLib — это больше, чем просто сайт. Это возможность сделать чтение частью своей жизни и жизни других людей.</p>
        <div class="d-flex justify-content-center gap-3">
            @auth
                <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg px-5">
                    <i class="fas fa-book-open me-2"></i>Перейти к книгам
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5">
                    <i class="fas fa-user-plus me-2"></i>Зарегистрироваться
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-5">
                    <i class="fas fa-sign-in-alt me-2"></i>Войти
                </a>
            @endauth
        </div>
        <p class="text-muted mt-4">
            <i class="fas fa-quote-left me-2"></i>
            Добро пожаловать в BookLib — твою личную вселенную книг
            <i class="fas fa-quote-right ms-2"></i>
        </p>
    </div>
</div>
@endsection