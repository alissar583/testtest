<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    public function login(Request $request, AuthService $authService)
    {
        $user = $authService->login($request->only('email', 'password'));
        Auth::login($user);
        return redirect()->intended('dashboard');
    }
}
