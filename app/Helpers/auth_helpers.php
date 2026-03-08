<?php


if (! function_exists('current_user')) {
    function current_user(): ?\App\Models\User
    {
        return auth()->user();
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }
}




