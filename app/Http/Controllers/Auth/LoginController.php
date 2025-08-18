<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth; 
class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Ke mana user akan diarahkan setelah login.
     */
    protected function redirectTo()
    {
        if (Auth::user()->role === 'admin') {
            return '/admin';
        }

        return '/user/home';
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
