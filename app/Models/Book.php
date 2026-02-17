<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title', 
        'author', 
        'description', 
        'year', 
        'genre', 
        'rating', 
        'reviews_count',
        'cover_url' // ← ДОБАВЛЕНО ПОЛЕ ДЛЯ ОБЛОЖЕК
    ];
    
    // Связь с рецензиями
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    
    // Обновление рейтинга книги
    public function updateRating()
    {
        $this->reviews_count = $this->reviews()->count();
        
        if ($this->reviews_count > 0) {
            $this->rating = $this->reviews()->avg('rating');
        }
        
        $this->save();
    }
    
    /**
     * Получить URL обложки или заглушку
     */
    public function getCoverAttribute()
    {
        return $this->cover_url ?? asset('images/default-book-cover.jpg');
    }
}