<?php
// app/Helpers/BookCoverHelper.php

namespace App\Helpers;

class BookCoverHelper
{
    // Градиенты для обложек
    private static $gradients = [
        'cover-gradient-1', 'cover-gradient-2', 'cover-gradient-3',
        'cover-gradient-4', 'cover-gradient-5', 'cover-gradient-6',
        'cover-gradient-7', 'cover-gradient-8', 'cover-gradient-9',
        'cover-gradient-10', 'cover-gradient-11', 'cover-gradient-12',
        'cover-gradient-13', 'cover-gradient-14', 'cover-gradient-15'
    ];
    
    // Иконки для жанров
    private static $genreIcons = [
        'Роман' => 'fa-heart',
        'Исторический роман' => 'fa-landmark',
        'Повесть' => 'fa-book-open',
        'Эпос' => 'fa-crown',
        'Поэзия' => 'fa-feather-alt',
        'Детектив' => 'fa-search',
        'Фантастика' => 'fa-rocket',
        'Философский роман' => 'fa-brain',
        'Антиутопия' => 'fa-exclamation-triangle',
        'Сказка' => 'fa-magic',
        'Социальный роман' => 'fa-users',
        'Рассказы' => 'fa-file-alt',
        'Современный роман' => 'fa-city',
        'Роман-эпопея' => 'fa-mountain',
        'default' => 'fa-book'
    ];
    
    // Классы цветов для иконок
    private static $genreIconClasses = [
        'Роман' => 'icon-color-roman',
        'Исторический роман' => 'icon-color-historical',
        'Повесть' => 'icon-color-story',
        'Эпос' => 'icon-color-epos',
        'Поэзия' => 'icon-color-poetry',
        'Детектив' => 'icon-color-detective',
        'Фантастика' => 'icon-color-fantasy',
        'Философский роман' => 'icon-color-philosophical',
        'Антиутопия' => 'icon-color-antiutopia',
        'Сказка' => 'icon-color-fairy',
        'Социальный роман' => 'icon-color-social',
        'Рассказы' => 'icon-color-stories',
        'Современный роман' => 'icon-color-modern',
        'Роман-эпопея' => 'icon-color-historical',
        'default' => ''
    ];
    
    // Сокращения жанров
    private static $genreShort = [
        'Роман' => 'РОМ',
        'Исторический роман' => 'ИСТ',
        'Повесть' => 'ПОВ',
        'Эпос' => 'ЭПО',
        'Поэзия' => 'ПОЭ',
        'Детектив' => 'ДЕТ',
        'Фантастика' => 'ФАН',
        'Философский роман' => 'ФИЛ',
        'Антиутопия' => 'АНТ',
        'Сказка' => 'СКА',
        'Социальный роман' => 'СОЦ',
        'Рассказы' => 'РАС',
        'Современный роман' => 'СОВ',
        'Роман-эпопея' => 'ЭПОП',
    ];
    
    /**
     * Генерирует данные для обложки книги
     */
    public static function generate($book)
    {
        // Используем ID книги для выбора градиента
        $bookId = is_object($book) ? $book->id : (is_array($book) ? $book['id'] : 1);
        $gradientIndex = ($bookId - 1) % count(self::$gradients);
        $gradientClass = self::$gradients[$gradientIndex];
        
        // Получаем жанр
        $genre = is_object($book) ? $book->genre : (is_array($book) ? $book['genre'] : 'default');
        
        // Получаем иконку для жанра
        $icon = self::$genreIcons[$genre] ?? self::$genreIcons['default'];
        
        // Получаем класс цвета для иконки
        $iconColorClass = self::$genreIconClasses[$genre] ?? self::$genreIconClasses['default'];
        
        // Получаем HEX цвет для иконки
        $iconColor = self::getIconColor($genre);
        
        // Получаем название книги
        $title = is_object($book) ? $book->title : (is_array($book) ? $book['title'] : '');
        
        // Генерируем короткий текст из названия
        $shortTitle = self::getShortTitle($title);
        
        // Сокращение жанра
        $shortGenre = self::$genreShort[$genre] ?? substr($genre, 0, 3);
        
        return [
            'gradient_class' => $gradientClass,
            'icon' => $icon,
            'icon_color_class' => $iconColorClass,
            'icon_color' => $iconColor,
            'short_title' => $shortTitle,
            'short_genre' => $shortGenre,
            'full_genre' => $genre
        ];
    }
    
    /**
     * Получает короткое название (2-3 символа)
     */
    private static function getShortTitle($title)
    {
        if (empty($title)) return 'БК';
        
        // Удаляем кавычки и лишние пробелы
        $cleanTitle = preg_replace('/["\']/', '', $title);
        $cleanTitle = trim($cleanTitle);
        
        // Если короткое название, возвращаем как есть
        if (mb_strlen($cleanTitle) <= 3) {
            return mb_strtoupper($cleanTitle);
        }
        
        // Для длинных названий пытаемся взять первые буквы
        $words = explode(' ', $cleanTitle);
        $letters = '';
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $firstChar = mb_substr($word, 0, 1);
                if (preg_match('/[a-zA-Zа-яА-Я]/u', $firstChar)) {
                    $letters .= $firstChar;
                    if (mb_strlen($letters) >= 2) break;
                }
            }
        }
        
        // Если набрали хотя бы 2 буквы
        if (mb_strlen($letters) >= 2) {
            return mb_strtoupper($letters);
        }
        
        // Иначе первые 2 символа названия
        return mb_strtoupper(mb_substr($cleanTitle, 0, 2));
    }
    
    /**
     * Получает HEX цвет для иконки по жанру
     */
    private static function getIconColor($genre)
    {
        $colors = [
            'Роман' => '#ff6b6b',
            'Исторический роман' => '#4ecdc4',
            'Повесть' => '#ffd93d',
            'Эпос' => '#6b5b95',
            'Поэзия' => '#95e1d3',
            'Детектив' => '#ff9c71',
            'Фантастика' => '#4a90e2',
            'Философский роман' => '#9b59b6',
            'Антиутопия' => '#e74c3c',
            'Сказка' => '#f368e0',
            'Социальный роман' => '#1abc9c',
            'Рассказы' => '#f39c12',
            'Современный роман' => '#3498db',
            'Роман-эпопея' => '#4ecdc4',
            'default' => '#2c3e50'
        ];
        
        return $colors[$genre] ?? $colors['default'];
    }
}