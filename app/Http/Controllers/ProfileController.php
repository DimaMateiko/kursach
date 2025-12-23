<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Workout;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WorkoutsExport;

class ProfileController extends Controller
{
    /**
     * Отображение личного кабинета с графиками и кнопкой экспорта.
     */
    public function dashboard(): View
    {
        $user = auth()->user();

        // Получаем все тренировки пользователя
        $workouts = Workout::with('exerciseTypes')
            ->where('user_id', $user->id)
            ->orderBy('date')
            ->get();

        // Данные для графиков
        $dates = $workouts->pluck('date')->map(fn($d) => $d instanceof \Carbon\Carbon ? $d->format('Y-m-d') : $d);

        $totalExercises = $workouts->map(fn($w) => $w->exerciseTypes->count());
        $totalWeight = $workouts->map(function($w){
            return $w->exerciseTypes->sum(fn($e) => ($e->pivot->weight ?? 0) * ($e->pivot->sets ?? 0) * ($e->pivot->reps ?? 0));
        });

        return view('dashboard', compact('dates', 'totalExercises', 'totalWeight'));
    }

    /**
     * Экспорт тренировок пользователя в Excel.
     */
    public function exportExcel()
    {
        return Excel::download(new WorkoutsExport(auth()->user()->id), 'workouts.xlsx');
    }

    /**
     * Форма редактирования профиля.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Обновление профиля.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Удаление пользователя.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
