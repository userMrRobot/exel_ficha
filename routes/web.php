<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/bitrix', [\App\Http\Controllers\Bitrix\BitrixController::class, 'index'])->name('bitrix.index');
    Route::post('/bitrix', [\App\Http\Controllers\Bitrix\BitrixController::class, 'storeForm'])->name('bitrix.store');

    Route::get('/projects', [ProjectController::class, 'index'])->name('project.index');
    Route::get('/projects/import', [ProjectController::class, 'import'])->name('project.import');
    Route::post('/projects/import', [ProjectController::class, 'importPost'])->name('project.import.post');

    Route::get('/tasks', [TaskController::class, 'index'])->name('task.index');
    Route::get('/tasks/{task}/failed_rows', [TaskController::class, 'failedRows'])->name('task.failed_rows');

    Route::get('/messages', [\App\Http\Controllers\MessageController::class, 'index'])->name('message.index');
    Route::post('/messages', [\App\Http\Controllers\MessageController::class, 'store'])->name('message.store');
});


Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
