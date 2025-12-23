<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class StartController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Берем последние 3 тренировки пользователя
        $workouts = $user->workouts()->latest()->take(3)->get();

        return view('start', compact('user', 'workouts'));
    }
}
