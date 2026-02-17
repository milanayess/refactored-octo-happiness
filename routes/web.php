<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;

// Главная
Route::get('/', [BookController::class, 'home'])->name('home');

// Книги
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');
Route::post('/books/{id}/review', [BookController::class, 'addReview'])->name('books.addReview');

// Топ и О сайте
Route::get('/top', function () { 
    $books = App\Models\Book::orderBy('rating', 'desc')->take(10)->get();
    return view('top', compact('books')); 
})->name('top');

Route::get('/about', function () { 
    return view('about'); 
})->name('about');

// АВТОРИЗАЦИЯ
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); // ← ЭТА СТРОКА

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Wishlist (для авторизованных пользователей)
Route::middleware(['auth'])->group(function () {
    Route::post('/books/{book}/wishlist', [App\Http\Controllers\WishlistController::class, 'add'])
         ->name('books.add-to-wishlist');
    Route::post('/books/{book}/status', [App\Http\Controllers\WishlistController::class, 'updateStatus'])
         ->name('books.update-status');
    Route::post('/books/{book}/remove', [App\Http\Controllers\WishlistController::class, 'remove'])
         ->name('books.remove-status');
});

// Страница контактов
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Обработка формы (пока просто редирект с сообщением)
Route::post('/contact', function (Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string',
        'message' => 'required|string|min:10',
    ]);
    
    // Здесь можно добавить отправку email
    // Mail::to('info@booklib.com')->send(new ContactFormMail($request->all()));
    
    return redirect()->route('contact')->with('success', 'Спасибо за обращение! Мы ответим вам в ближайшее время.');
})->name('contact.send');

// Профиль (только для авторизованных)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});