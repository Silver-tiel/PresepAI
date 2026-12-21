<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PakAiPageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect('/cuanjujur') : redirect()->route('login');
});

Route::get('/dashboard', [PakAiPageController::class, 'dashboard'])->name('pakai.dashboard');
Route::get('/transactions', [PakAiPageController::class, 'transactions'])->name('pakai.transactions');
Route::get('/products', [PakAiPageController::class, 'products'])->name('pakai.products');
Route::get('/ingredients', [PakAiPageController::class, 'ingredients'])->name('pakai.ingredients');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

require __DIR__.'/cuanjujur.php';
