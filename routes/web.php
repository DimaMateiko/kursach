<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

Route::get('/')->name('home');
Route::redirect('/', '/workouts');



Route::middleware(['auth', 'CheckAdmin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/edit/{user}', [AdminController::class, 'editUser'])->name('admin.editUser'); // <-- новый
    Route::post('/block/{user}', [AdminController::class, 'blockUser'])->name('admin.blockUser');
    Route::post('/unblock/{user}', [AdminController::class, 'unblockUser'])->name('admin.unblockUser');
    Route::delete('/delete/{user}', [AdminController::class, 'deleteUser'])->name('admin.deleteUser');
    Route::put('/update/{user}', [AdminController::class, 'updateUser'])->name('admin.updateUser');

});


// User logged in
Route::middleware(['auth'])->group(function () {
    Route::middleware(['auth'])->get('/home', [HomeController::class, 'index'])
    ->name('home');
    
    // Workout routes
    Route::get('/workouts', [WorkoutController::class, 'index'])->name('workouts.index');
    Route::get('/workouts/create', [WorkoutController::class, 'create'])->name('workouts.create');
    Route::post('/workouts', [WorkoutController::class, 'store'])->name('workouts.store');

    // User owner of workout
    Route::middleware(['CheckWorkoutOwner'])->group(function () {
        // Workout routes
        Route::get('/workouts/{workout}', [WorkoutController::class, 'show'])->name('workouts.show');
        Route::get('/workouts/{workout}/edit', [WorkoutController::class, 'edit'])->name('workouts.edit');
        Route::put('/workouts/{workout}', [WorkoutController::class, 'update'])->name('workouts.update');
        Route::delete('/workouts/{workout}', [WorkoutController::class, 'destroy'])->name('workouts.destroy');
    });

    // Route::get('/admin', [AdminController::class, 'dashboard'])
    //     ->middleware('checkAdmin')
    //     ->name('admin.dashboard');

    // Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])
    //     ->middleware('checkAdmin')
    //     ->name('admin.deleteUser');

    // Route::get('/admin/users/{user}/edit', [AdminController::class, 'editUser'])
    //     ->middleware('checkAdmin')
    //     ->name('admin.editUser');

    // Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])
    //     ->middleware('checkAdmin')
    //     ->name('admin.updateUser');

    // Session routes
    Route::get('/sessions/', [SessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
    Route::post('/sessions', [SessionController::class, 'store'])->name('sessions.store');

    // User owner of session
    Route::middleware(['CheckSessionOwner'])->group(function () {
        // Session routes
        Route::get('/sessions/{session}', [SessionController::class, 'show'])->name('sessions.show');
        Route::get('/sessions/{session}/edit', [SessionController::class, 'edit'])->name('sessions.edit');
        Route::put('/sessions/{session}', [SessionController::class, 'update'])->name('sessions.update');
        Route::delete('/sessions/{session}', [SessionController::class, 'destroy'])->name('sessions.destroy');
    });

    // Breeze routes
    Route::get('/dashboard', [ProfileController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/export', [ProfileController::class, 'exportExcel'])->name('dashboard.export');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

require __DIR__ . '/auth.php';
