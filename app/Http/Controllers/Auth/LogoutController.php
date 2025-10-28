<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LogoutController extends Controller
{
    public function logout(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate(); // hapus session
        request()->session()->regenerateToken(); // regenerate CSRF token
        return redirect(route('warga.home'));
    }

    
    
}
