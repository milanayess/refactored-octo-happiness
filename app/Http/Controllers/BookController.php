<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Главная страница
    public function home()
    {
        // Берем популярные книги (по рейтингу)
        $books = Book::withCount('reviews')
                    ->orderBy('rating', 'desc')
                    ->limit(6)
                    ->get();
        
        // Берем последние рецензии
        $recentReviews = Review::with('book')
                              ->latest()
                              ->limit(3)
                              ->get();
        
        // Просто передаем книги, без обложек
        return view('home', compact('books', 'recentReviews'));
    }
    
    // Список всех книг
    public function index(Request $request)
    {
        $query = Book::withCount('reviews');
        
        // Поиск
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }
        
        // Фильтр по жанру
        if ($request->has('genre') && $request->genre) {
            $query->where('genre', $request->genre);
        }
        
        // Сортировка
        $books = $query->orderBy('rating', 'desc')->paginate(12);
        
        // Возвращаем просто книги, без обложек
        return view('books.index', compact('books'));
    }
    
    // Страница одной книги
    public function show($id)
    {
        $book = Book::with('reviews')->findOrFail($id);
        // Убираем генерацию обложки
        return view('books.show', compact('book'));
    }
    
    // Форма добавления рецензии
    public function addReview(Request $request, $id)
    {
        $request->validate([
            'author_name' => 'required|string|max:100',
            'content' => 'required|string|min:10|max:2000',
            'rating' => 'required|integer|between:1,5'
        ]);
        
        $book = Book::findOrFail($id);
        
        $review = new Review();
        $review->book_id = $book->id;
        $review->author_name = $request->author_name;
        $review->content = $request->content;
        $review->rating = $request->rating;
        $review->save();
        
        // Обновляем рейтинг книги
        $book->updateRating();
        
        return redirect()->back()->with('success', 'Рецензия добавлена!');
    }
}