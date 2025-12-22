<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserRegistered;
use App\Http\Requests\RegisterUserRequest;
use App\Services\AuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class RegisteredController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService,)
    {
        $this->authService = $authService;
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(RegisterUserRequest $request)
    { 
        $credentials = $request->validated();

        $user = $this->authService->registerUser($credentials);

        UserRegistered::dispatch($user);

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
