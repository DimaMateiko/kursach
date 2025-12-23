<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdmin
{
    /**
     * Проверка, что пользователь — администратор.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user || $user->email !== 'admin@example.com') {
            // Перенаправляем обычного пользователя на домашнюю страницу
            return redirect()->route('home');
        }

        return $next($request);
    }
}
