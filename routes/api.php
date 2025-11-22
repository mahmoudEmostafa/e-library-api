<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//User Api

Route::get('user/profile', [UserController::class, 'userProfile'])->middleware('auth:sanctum');

Route::post("user/register",[UserController::class, "register"]);
Route::post("user/login",[UserController::class, "login"]);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('user/change-password', [UserController::class, 'changePassword']);
    Route::post("user/logout",[UserController::class, "logout"]);
});


//Books Apis

Route::get('books/', [BookController::class, 'index'])->middleware('auth:sanctum');
Route::get('books/{book_id}', [BookController::class, 'show'])->middleware('auth:sanctum');
Route::post('books', [BookController::class, 'store'])->middleware('auth:sanctum');
Route::post('books/{book}/favorite', [BookController::class, 'addFavorite'])->middleware('auth:sanctum');
Route::delete('books/{book}/favorite', [BookController::class, 'removeFavorite'])->middleware('auth:sanctum');
Route::post('books/{book}/download', [BookController::class, 'downloadBook'])->middleware('auth:sanctum');
Route::post('books/{book}/reviews', [BookController::class, 'addReview'])->middleware('auth:sanctum');
Route::get('books/{book}/reviews', [BookController::class, 'getReviews']);
Route::put('books/{book}', [BookController::class, 'update'])->middleware('auth:sanctum');
Route::delete('books/{book}', [BookController::class, 'destroy'])->middleware('auth:sanctum');
Route::get('user/favourites', [UserController::class, 'getUserFavorites'])->middleware('auth:sanctum');
Route::get('user/downloads', [UserController::class, 'getUserDownloads'])->middleware('auth:sanctum');
Route::get('user/reviews', [UserController::class, 'getUserReviews'])->middleware('auth:sanctum');


Route::get('admin/stats', [AdminController::class, 'getStats'])->middleware('auth:sanctum');