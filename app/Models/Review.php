<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'book_id', 
        'user_id',      // добавил user_id в fillable
        'author_name', 
        'content', 
        'rating', 
        'likes'
    ];
    
    /**
     * Связь с книгой
     * Одна рецензия принадлежит одной книге
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
    
    /**
     * Связь с пользователем
     * Одна рецензия принадлежит одному пользователю
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
 * Получить имя автора рецензии
 * Теперь всегда берем author_name из базы
 */
public function getAuthorNameAttribute()
{
    return $this->attributes['author_name'] ?? 'Аноним';
}
    
    /**
     * Проверка, принадлежит ли рецензия текущему пользователю
     */
    public function isOwnedBy(User $user)
    {
        return $this->user_id === $user->id;
    }
    
    /**
     * Локальный скоуп для получения рецензий пользователя
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
    
    /**
     * Локальный скоуп для получения рецензий книги
     */
    public function scopeByBook($query, $bookId)
    {
        return $query->where('book_id', $bookId);
    }
    
    /**
     * Локальный скоуп для получения последних рецензий
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}