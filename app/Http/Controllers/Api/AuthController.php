<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    public function login($credentials)
    {
        auth('api')->attempt($credentials);

        return auth('api')->user();
        // $user = User::where('email', $credentials['email'])->first();

        // if (! $user || ! Hash::check($credentials['password'], $user->password)) {
        //     throw ValidationException::withMessages([
        //         'email' => ['Invalid credentials.'],
        //     ]);
        // }

        return $user;
    }
}
