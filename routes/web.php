<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoutineController;
use App\Http\Controllers\WorkoutLogController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/routines');

Route::get('/dashboard', function () {
    return redirect()->route('routines.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('routines', RoutineController::class);

    // Registros de ejercicios/cargas asociados a una rutina
    Route::post('/routines/{routine}/logs', [WorkoutLogController::class, 'store'])
        ->name('routines.logs.store');
    Route::get('/logs/{workoutLog}/edit', [WorkoutLogController::class, 'edit'])
        ->name('logs.edit');
    Route::put('/logs/{workoutLog}', [WorkoutLogController::class, 'update'])
        ->name('logs.update');
    Route::delete('/logs/{workoutLog}', [WorkoutLogController::class, 'destroy'])
        ->name('logs.destroy');

    // Perfil de usuario (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Panel administrativo protegido por Gate 'manage-users'
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('can:manage-users')
        ->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        });
});

require __DIR__.'/auth.php';
