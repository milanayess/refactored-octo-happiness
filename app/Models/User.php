<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Добавляем импорт нужных моделей
use App\Models\Review;
use App\Models\Book;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Связь с рецензиями пользователя
     * Один пользователь имеет много рецензий
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Связь с книгами (многие ко многим)
     * через таблицу book_user со статусами
     * Один пользователь может иметь много книг,
     * одна книга может быть у многих пользователей
     */
    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_user')
                    ->withPivot('status')
                    ->withTimestamps();
    }

    /**
     * Книги со статусом "Хочу прочитать"
     */
    public function wishlist()
    {
        return $this->belongsToMany(Book::class, 'book_user')
                    ->wherePivot('status', 'wishlist')
                    ->withTimestamps();
    }

    /**
     * Книги со статусом "Читаю сейчас"
     */
    public function reading()
    {
        return $this->belongsToMany(Book::class, 'book_user')
                    ->wherePivot('status', 'reading')
                    ->withTimestamps();
    }

    /**
     * Книги со статусом "Прочитано"
     */
    public function read()
    {
        return $this->belongsToMany(Book::class, 'book_user')
                    ->wherePivot('status', 'read')
                    ->withTimestamps();
    }

    /**
     * Проверка, есть ли книга в списке пользователя
     */
    public function hasBookInList($bookId)
    {
        return $this->books()->where('book_id', $bookId)->exists();
    }

    /**
     * Получить статус книги для пользователя
     */
    public function getBookStatus($bookId)
    {
        $book = $this->books()->where('book_id', $bookId)->first();
        return $book ? $book->pivot->status : null;
    }
    
    /**
     * Получить количество книг в каждом статусе
     */
    public function getBooksCountAttribute()
    {
        return [
            'wishlist' => $this->wishlist()->count(),
            'reading' => $this->reading()->count(),
            'read' => $this->read()->count(),
        ];
    }
}