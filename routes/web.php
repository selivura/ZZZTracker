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

Route::get('/heroes', [HeroController::class, 'index']);

Route::get('/users/{id}', [UserController::class, 'show']);


Route::get('/heroes/create', [HeroController::class, 'create'])->middleware('auth');
Route::post('/heroes', [HeroController::class, 'store'])->middleware('auth');

Route::get('/heroes/edit/{id}', [HeroController::class, 'edit'])->middleware('auth');
Route::post('/heroes/{id}', [HeroController::class, 'update'])->middleware('auth');

Route::get('/heroes/destroy/{id}', [HeroController::class, 'destroy'])->middleware('auth');

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout']);
Route::post('/auth', [LoginController::class, 'authenticate']);

Route::get('/error', function () {
    return view('error', ['message' => session('message')]);
});
