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
    Route::get('/user_memo/edit/{userMemo}', [UserMemoController::class, 'edit'])->name('user_memo.edit');
    Route::patch('/user_memo/update/{userMemo}', [UserMemoController::class, 'update'])->name('user_memo.update');
    Route::delete('/user_memo/destroy/{userMemo}', [UserMemoController::class, 'destroy'])->name('user_memo.destroy');
    Route::get('/user_memo/show/{userMemo}', [UserMemoController::class, 'show'])->name('user_memo.show');
});

require __DIR__.'/auth.php';
