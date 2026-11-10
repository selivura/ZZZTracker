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


Route::get('/heroes/create', [HeroController::class, 'create']);
Route::post('/heroes', [HeroController::class, 'store']);

Route::get('/heroes/edit/{id}', [HeroController::class, 'edit']);
Route::post('/heroes/{id}', [HeroController::class, 'update']);

Route::get('/heroes/destroy/{id}', [HeroController::class, 'destroy']);