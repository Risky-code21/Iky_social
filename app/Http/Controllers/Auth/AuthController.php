<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Services\AuthService;
use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService,)
    {
        $this->authService = $authService;
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|',
        ]);

        if ($this->authService->loginUser($credentials)) {
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'sistem' => 'Kredensial yang Anda berikan tidak cocok dengan data kami.',
        ]);
    }
}