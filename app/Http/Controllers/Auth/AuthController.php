<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // validation
        $errors = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);
        // create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        if ($user) {
            return response()->json([
                'message' => 'User created successfully',
                'user' => $user
            ], 201);
        } else {
            return response()->json([
                'message' => 'User not created',
            ], 500);
        }
        // return token
    }
    public function login(Request $request)
    {
        // validate
        $request->validate([

            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);
        // check user
        if (!auth()->attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }
        // create token
        $user = User::where('email', $request->email)->first();
        $token = $user->createToken('auth_token', ['*'], now()->addWeek())->plainTextToken;
        // return token
        return response()->json([
            'message' => 'User logged in successfully',
            'token' => $token,
            'user' => $user
        ], 200);
    }
    public function logout(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        $user->currentAccessToken()->delete();
        return response()->json([
            'message' => 'User logged out successfully',
        ], 200);
    }
    public function getUser(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ], 200);
    }
}
