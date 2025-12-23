<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $workouts = Workout::with('exerciseTypes')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5) // последние 5 тренировок
            ->get();

        return view('home.start', compact('workouts'));
    }
}
