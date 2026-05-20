<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;

Route::get('/', fn () => view('welcome'));
//auth
//to show the form page
Route::get('/register',[RegisteredUserController::class,'create'])->middleware('guest');
//to register the user via the post request
Route::post('/register',[RegisteredUserController::class,'store'])->middleware('guest');

Route::get('/login',[SessionController::class,'create'])->middleware('guest');
Route::post('/login',[SessionController::class,'store'])->middleware('guest');

Route::post('/logout',[SessionController::class,'destroy'])->middleware('auth');