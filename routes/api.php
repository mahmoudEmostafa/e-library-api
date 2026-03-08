<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//User Api

Route::get('user/profile', [UserController::class, 'userProfile'])->middleware('auth:sanctum');

Route::post("user/register",[UserController::class, "register"]);
Route::post("user/login",[UserController::class, "login"])->middleware('throttle:3,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('user/change-password', [UserController::class, 'changePassword']);
    Route::post("user/logout",[UserController::class, "logout"]);
});


//Books Apis

Route::get('books/', [BookController::class, 'index'])->middleware('auth:sanctum');
Route::get('books/{book_id}', [BookController::class, 'show'])->middleware('auth:sanctum');

Route::post('/books', [BookController::class, 'store'])
    ->middleware(['auth:sanctum', 'permission:create books']);
Route::post('books/{book}/favorite', [BookController::class, 'addFavorite'])->middleware('auth:sanctum');
Route::delete('books/{book}/favorite', [BookController::class, 'removeFavorite'])->middleware('auth:sanctum');
Route::post('books/{book}/download', [BookController::class, 'downloadBook'])->middleware('auth:sanctum');
Route::post('books/{book}/reviews', [BookController::class, 'addReview'])->middleware('auth:sanctum');
Route::get('books/{book}/reviews', [BookController::class, 'getReviews']);
Route::put('books/{book}', [BookController::class, 'update'])->middleware(['auth:sanctum', 'admin']);

Route::delete('/books/{book}', [BookController::class, 'destroy'])
    ->middleware(['auth:sanctum', 'permission:delete books']);
Route::get('user/favourites', [UserController::class, 'getUserFavorites'])->middleware('auth:sanctum');
Route::get('user/downloads', [UserController::class, 'getUserDownloads'])->middleware('auth:sanctum');
Route::get('user/reviews', [UserController::class, 'getUserReviews'])->middleware('auth:sanctum');


Route::get('admin/stats', [AdminController::class, 'getStats'])
    ->middleware(['auth:sanctum', 'admin']);





    Route::middleware('auth:sanctum')->group(function () {

    Route::post('books/{book}/comments',
        [CommentController::class, 'addBookComment']);

    Route::get('books/{book}/comments',
        [CommentController::class, 'getBookComments']);

    Route::post('reviews/{review}/comments',
        [CommentController::class, 'addReviewComment']);

    Route::get('reviews/{review}/comments',
        [CommentController::class, 'getReviewComments']);
});

Route::delete('comments/{comment}',
    [CommentController::class, 'deleteComment']
)->middleware('auth:sanctum');


/*
|--------------------------------------------------------------------------
| Email Verification Routes
|--------------------------------------------------------------------------
*/

// إرسال رابط التحقق (يتطلب تسجيل دخول)
Route::middleware(['auth:sanctum', 'throttle:6,1'])->post(
    '/email/verification-notification',
    function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Verification link sent.'
        ]);
    }
);

// تأكيد الإيميل (بدون auth)
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return response()->json([
        'message' => 'Email verified successfully.'
    ]);
})->middleware('signed')->name('verification.verify');



Route::post('/forgot-password', [PasswordController::class, 'forgot']);


Route::get('/reset-password/{token}', function (Request $request, $token) {
    return response()->json([
        'token' => $token,
        'email' => $request->query('email'),
    ]);
})->name('password.reset');

Route::post('/reset-password', [PasswordController::class, 'reset']);

//google apis







/* Route::post('/make-admin', function (Request $request) {

    $user = User::find($request->user_id);

    if (!$user) {
        return response()->json([
            'message' => 'User not found'
        ], 404);
    }

    $user->assignRole('admin');

    return response()->json([
        'message' => 'User is now admin',
        'user' => $user
    ]);
}); */