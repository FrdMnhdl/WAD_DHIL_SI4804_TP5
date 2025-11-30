<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;
use Carbon\Carbon;


class AuthController extends Controller
{

    public function register(Request $request)
    {
        /**
         * ==========1===========
         * Validasi data registrasi yang masuk
         */
        $validator = Validator::make($request->all(), [
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:6|confirmed"
        ]);

         if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        /**
         * =========2===========
         * Buat user baru dan generate token API, atur masa berlaku token 1 jam
         */
          $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
        ]);

        // generate token
        $token = $user->createToken("auth_token")->plainTextToken;

        // ambil token model untuk set expires_at
        $tokenModel = PersonalAccessToken::findToken($token);
        $tokenModel->expires_at = Carbon::now()->addHour();
        $tokenModel->save();
        /**
         * =========3===========
         * Kembalikan response sukses dengan data $user dan $token
         */
         return response()->json([
            "message" => "Register success",
            "user" => $user,
            "token" => $token,
            "expires_at" => $tokenModel->expires_at
        ], 201);
    }


    public function login(Request $request)
    {
        /**
         * =========4===========
         * Validasi data login yang masuk
         */
        if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json([
            'message' => 'Invalid login credentials'
        ], 401);
    }

    $user = User::where('email', $request->email)->firstOrFail();
        /**
         * =========5===========
         * Generate token API untuk user yang terautentikasi
         * Atur token agar expired dalam 1 jam
         */
         $token = $user->createToken('auth_token')->plainTextToken;

          $tokenModel = PersonalAccessToken::findToken($token);
    $tokenModel->expires_at = now()->addHour();
    $tokenModel->save();

        /**
         * =========6===========
         * Kembalikan response sukses dengan data $user dan $token
         */
        return response()->json([
        'message' => 'Login successful.',
        'data' => [
            'user' => $user,
            'token' => $token,
            'expires_at' => $tokenModel->expires_at
        ]
    ], 200);
}


    public function logout(Request $request)
    {
        /**
         * =========7===========
         * Invalidate token yang digunakan untuk autentikasi request saat ini
         */
        $request->user()->currentAccessToken()->delete();


        /**
         * =========8===========
         * Kembalikan response sukses
         */
        return response()->json([
            "message" => "Logged out successfully"
        ], 200);

    }
}