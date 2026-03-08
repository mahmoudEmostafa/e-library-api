<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\BookResource;
use App\Http\Resources\ReviewResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   
    //

    public function register (RegisterUserRequest $request ) {
        $validatedData = $request->validated();
       $user = User::create([
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'password' => Hash::make($validatedData['password']), // ← تشفير كلمة المرور
    ]);
    $user->assignRole('user');
    $user->sendEmailVerificationNotification();
return response()->json([
        'message' => 'Account created. Verification email sent.'
    ,"User" => $user], 201);
               
    }

    public function login (LoginUserRequest $request) {

        $validatedData = $request->validated();
        if (!Auth::attempt($request->only("email", "password"))) {
            return response()->json(
                [
                    "message" => "unvalid email or password"
                ],
                401
            );
        }
        $user=User::where("email",$request->email)->firstOrFail();
        $token=$user->createToken("auth_token")->plainTextToken;
         return response()->Json(
            [
                "message" => "Login Sucessfuly",
                "User" => $user,
                "Token"=>$token
            ],
            202
        );


    }
    
     
    public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Logged out successfully'
    ]);
}


public function changePassword(ChangePasswordRequest $request)
{
    $user = $request->user(); // المستخدم الحالي

    // التحقق من أن كلمة المرور الحالية صحيحة
    if (!Hash::check($request->current_password, $user->password)) {
        return response()->json([
            'message' => 'Current password is incorrect.'
        ], 400);
    }

    // تحديث كلمة المرور
    $user->update([
        'password' => Hash::make($request->new_password)
    ]);

    return response()->json([
        'message' => 'Password changed successfully.'
    ], 200);
}


// app/Http/Controllers/UserController.php



public function getUserFavorites(Request $request)
{
    $user = $request->user();

    $favoriteBooks = $user->favourites()
        ->with('book.categories', 'book.reviews')
        ->get()
        ->pluck('book');

    return BookResource::collection($favoriteBooks);
}


public function getUserDownloads(Request $request)
{
    $user = $request->user();

    $downloadedBooks = $user->downloads()
        ->with('book.categories', 'book.reviews')
        ->get()
        ->pluck('book');

    return BookResource::collection($downloadedBooks);
}

public function getUserReviews(Request $request)
{
    $user = $request->user();

    $reviews = $user->reviews()->with('book')->latest()->get();

    return ReviewResource::collection($reviews);
}
















public function userProfile(Request $request)
{
    return new UserResource($request->user());
}

    
}