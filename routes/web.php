<?php

use App\Http\Controllers\HeroController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello', ['title' => 'Hello world!']);
});

Route::get('/resource/{id}', [ResourceController::class, 'show']);

Route::get('/heroes', [HeroController::class, 'index'])->name('heroes.index');

Route::get('/users/{id}', [UserController::class, 'show']);

Route::middleware('auth')->group(function () {
    Route::get('/heroes/create', [HeroController::class, 'create'])->name('heroes.create');
    Route::post('/heroes', [HeroController::class, 'store'])->name('heroes.store');
    Route::get('/heroes/{hero}/edit', [HeroController::class, 'edit'])->name('heroes.edit');
    Route::put('/heroes/{hero}', [HeroController::class, 'update'])->name('heroes.update');
    Route::delete('/heroes/{hero}', [HeroController::class, 'destroy'])->name('heroes.destroy');
});

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/auth', [LoginController::class, 'authenticate'])->name('authenticate');

Route::get('/error', function () {
    return view('error', ['message' => session('message')]);
});
