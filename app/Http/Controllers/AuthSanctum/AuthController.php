<?php

namespace App\Http\Controllers\AuthSanctum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
//            'device_name' => ['required'], // имя устройства для токена
        ]);

        $user = User::where('email', $cred['email'])->first();
        if (!$user || !Hash::check($cred['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        // abilities (scopes) можно задать массивом
        $token = $user->createToken($cred['device_name']??'NONE', ['*'])->plainTextToken;

        return response()->json(['token' => $token]);
    }

    public function logout(Request $request)
    {
        // Отозвать текущий токен
        $request->user()->currentAccessToken()->delete();
        return response()->json(['ok' => true]);
    }
}
