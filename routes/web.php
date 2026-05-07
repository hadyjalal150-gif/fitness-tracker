<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $workouts = $user->workouts();
    
    $totalWorkouts = $workouts->count();
    $totalCalories = $workouts->sum('calories_burned');
    $totalDuration = $workouts->sum('duration');
    $recentWorkouts = $workouts->orderBy('workout_date', 'desc')->take(5)->get();

    // Chart Data: Calories burned per day for the last 7 days
    $chartData = $user->workouts()
        ->selectRaw('workout_date, SUM(calories_burned) as total_calories')
        ->where('workout_date', '>=', now()->subDays(7))
        ->groupBy('workout_date')
        ->orderBy('workout_date')
        ->get();

    $chartLabels = $chartData->pluck('workout_date')->map(fn($date) => \Carbon\Carbon::parse($date)->format('M d'));
    $chartValues = $chartData->pluck('total_calories');

    return view('dashboard', compact('totalWorkouts', 'totalCalories', 'totalDuration', 'recentWorkouts', 'chartLabels', 'chartValues'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('workouts', WorkoutController::class);
});

require __DIR__.'/auth.php';
