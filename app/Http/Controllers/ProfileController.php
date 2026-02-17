<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Показать профиль пользователя
     */
    public function show()
    {
        $user = Auth::user();
        
        // Получаем списки книг пользователя
        $wishlist = $user->books()->wherePivot('status', 'wishlist')->get();
        $reading = $user->books()->wherePivot('status', 'reading')->get();
        $read = $user->books()->wherePivot('status', 'read')->get();
        
        // Получаем рецензии пользователя
        $reviews = collect(); // пустая коллекция
        
        return view('profile', compact('user', 'wishlist', 'reading', 'read', 'reviews'));
    }
    
    /**
     * Обновить профиль
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);
        
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        
        return back()->with('success', 'Профиль обновлен');
    }
}