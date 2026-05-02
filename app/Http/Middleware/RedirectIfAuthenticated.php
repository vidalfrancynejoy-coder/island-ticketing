<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\RedirectIfAuthenticated as Middleware;
use Illuminate\Support\Facades\Route;

class RedirectIfAuthenticated extends Middleware
{
    protected function redirectTo($request)
    {
        if (Route::has('dashboard')) {
            return route('dashboard');
        }
    }
}
