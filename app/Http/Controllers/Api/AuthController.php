<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request, TokenService $tokens): JsonResponse
    {
        $request->validate([
            'email' => 'required_without:username|email',
            'username' => 'required_without:email|string',
            'password' => 'required|string',
        ]);

        $identity = $request->input('email') ?? $request->input('username');

        $user = User::query()
            ->where('email', $identity)
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Email/Username atau Password Salah!',
            ], 401);
        }

        $accessToken = $tokens->create($user);

        return response()->json([
            'status' => true,
            'message' => 'Login Berhasil!',
            'token' => $accessToken->plainTextToken,
        ]);
    }

    public function register(Request $request, TokenService $tokens): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $accessToken = $tokens->create($user);

        return response()->json([
            'status' => true,
            'message' => 'Registrasi Berhasil!',
            'token' => $accessToken->plainTextToken,
        ], 201);
    }

    public function logout(Request $request, TokenService $tokens): JsonResponse
    {
        $tokens->revokeCurrent($request->user());

        return response()->json([
            'status' => true,
            'message' => 'Logout Berhasil!',
        ]);
    }
}
