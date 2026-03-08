<?php

use App\Http\Controllers\Auth\SocialController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
    
});

Route::get('/auth/google', [SocialController::class,'redirectToGoogle']);

Route::get('/auth/google/callback', [SocialController::class,'handleGoogleCallback']);

