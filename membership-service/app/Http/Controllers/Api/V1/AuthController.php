<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// login for the 3rd party apps: they send email + password and get a token (Laravel Sanctum)
class AuthController extends Controller
{
    // POST /api/v1/login
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device' => 'nullable|string|max:50',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Wrong email or password'], 401);
        }

        $token = $user->createToken($data['device'] ?? 'gym-app')->plainTextToken;

        return [
            'token' => $token,
            'user' => $user->only('user_id', 'name', 'email', 'role'),
        ];
    }

    // POST /api/v1/logout -> deletes the token that was used
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return ['message' => 'Logged out'];
    }

    // GET /api/v1/me
    public function me(Request $request)
    {
        return $request->user()->only('user_id', 'name', 'email', 'phone', 'role');
    }
}
