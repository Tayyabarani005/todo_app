<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [TaskController::class, 'showTasks'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::post('/add-task', [TaskController::class, 'addTask'])->name('addTask');
Route::get('/task/complete/{id}', [TaskController::class, 'markComplete'])->name('markDone');
Route::post('/tasks/{id}/update', [TaskController::class, 'update'])->name('updateTask');
Route::get('/task/delete/{id}', [TaskController::class, 'deleteTask'])->name('deleteTask');


require __DIR__.'/auth.php';
