<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function register(array $data): User
    {
        return User::create($data);
    }

    public function login(array $credentials): string
    {
        if (! $token = Auth::guard('api')->attempt($credentials)) {
            throw new \DomainException('Invalid credentials');
        }

        return $token;
    }

    public function logout(): void
    {
        Auth::guard('api')->logout();
    }

    public function user(): User
    {
        return Auth::guard('api')->user();
    }

    public function refresh(): string
    {
        return JWTAuth::refresh(JWTAuth::getToken());
    }
}
