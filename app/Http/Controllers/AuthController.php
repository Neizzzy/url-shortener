<?php

namespace App\Http\Controllers;

use App\DTOs\UserDTO;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    public function login()
    {
        return view('auth.login');
    }

    public function registration()
    {
        return view('auth.registration');
    }

    public function auth(LoginRequest $request)
    {
        $dto = UserDTO::fromArray($request->validated());

        if ($this->authService->auth($dto)) {
            return redirect()->intended();
        }

        return back()->withInput()->withErrors([
            'email' => 'Неверный email или пароль'
        ]);

    }

    public function register(RegisterRequest $request)
    {
        $dto = UserDTO::fromArray($request->validated());
        $this->authService->register($dto);

        return redirect()->route('home');
    }

    public function logout()
    {
        $this->authService->logout();
        return redirect()->route('home');
    }
}
