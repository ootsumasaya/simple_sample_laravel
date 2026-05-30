<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserMemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/user_memo', [UserMemoController::class, 'index'])->name('user_memo.index');
    Route::get('/user_memo/create', [UserMemoController::class, 'create'])->name('user_memo.create');
    Route::post('/user_memo/store', [UserMemoController::class, 'store'])->name('user_memo.store');
});

require __DIR__.'/auth.php';
