<?php

use App\Http\Controllers\HeroController;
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