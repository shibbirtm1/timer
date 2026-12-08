<?php

use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TimerController;
use App\Http\Controllers\TimerSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'use24HourClock' => request()->user()?->use_24_hour_clock ?? false,
    ]);
})->name('home');

Route::get('/timer', TimerController::class)->name('timer');

Route::get('/dashboard', function () {
    return redirect()->route('history.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/history', HistoryController::class)->name('history.index');
    Route::post('/sessions', [TimerSessionController::class, 'store'])->name('sessions.store');
    Route::delete('/sessions/{timerSession}', [TimerSessionController::class, 'destroy'])->name('sessions.destroy');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::patch('/settings', [SettingsController::class, 'update'])->name('settings.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
