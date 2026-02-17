<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Добавить книгу в список "Хочу прочитать"
     */
    public function add(Book $book)
    {
        auth()->user()->books()->syncWithoutDetaching([
            $book->id => ['status' => 'wishlist']
        ]);
        
        return back()->with('success', 'Книга добавлена в список "Хочу прочитать"');
    }
    
    /**
     * Обновить статус книги
     */
    public function updateStatus(Request $request, Book $book)
    {
        $request->validate([
            'status' => 'required|in:wishlist,reading,read'
        ]);
        
        auth()->user()->books()->updateExistingPivot($book->id, [
            'status' => $request->status
        ]);
        
        $statusText = [
            'wishlist' => 'Хочу прочитать',
            'reading' => 'Читаю',
            'read' => 'Прочитано'
        ];
        
        return back()->with('success', 'Статус изменен на "' . $statusText[$request->status] . '"');
    }
    
    /**
     * Удалить книгу из списков
     */
    public function remove(Book $book)
    {
        auth()->user()->books()->detach($book->id);
        
        return back()->with('success', 'Книга удалена из ваших списков');
    }
}