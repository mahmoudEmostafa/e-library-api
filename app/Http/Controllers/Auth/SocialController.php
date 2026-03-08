<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function redirectToGoogle()
{
    return Socialite::driver('google')->redirect();
}

public function handleGoogleCallback()
{
    $googleUser = Socialite::driver('google')->stateless()->user();

    $user = User::updateOrCreate(
        [
            'email' => $googleUser->email
        ],
        [
            'name' => $googleUser->name,
            'google_id' => $googleUser->id,
        ]
    );

    Auth::login($user);

   $token = $user->createToken('google-token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token
    ]);
}
}
