<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class PasswordController extends Controller
{


public function forgot(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    Password::sendResetLink(
        $request->only('email')
    );

    return response()->json([
        'message' => 'If the email exists, a reset link has been sent.'
    ]);
}
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json([
                'message' => 'Password reset successfully.'
            ])
            : response()->json([
                'message' => 'Invalid or expired token.'
            ], 400);
    }
}