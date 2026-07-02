<?php

namespace App\Services;

use App\DTOs\UserDTO;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function register(UserDTO $dto): User
    {
        $user = User::create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $dto->password
        ]);

        Auth::login($user);

        return $user;
    }

    public function auth(UserDTO $dto): bool
    {
        return Auth::attempt([
            'email' => $dto->email,
            'password' => $dto->password
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
    }
}
