<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/**
 * @group Authentication
 *
 * Endpoint untuk autentikasi user
 */

class AuthController extends Controller
{
    use ApiResponse;

    /**
     * Register user baru
     *
     * Daftarkan akun baru dan dapatkan token.
     *
     * @unauthenticated
     */

    public function register(RegisterRequest $request) {
        $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|string|unique:users,email",
            "password" => "required|string|min:8|confirmed",
        ]);

        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
        ]);

        $token = $user->createToken("auth_token")->plainTextToken;

        return $this->successResponse([
            "user" => $user,
            "token" => $token
        ], 'Register berhasil ', 201);
    }

    /**
     * Login user
     *
     * Login user dan dapatkan token untuk akses API.
     *
     * @unauthenticated
     */

    public function login(LoginRequest $request){
        $request->validate([
            "email" => "required|email",
            "password" => "required|string"
        ]);

        if(!Auth::attempt($request->only('email', 'password'))){
            return $this->errorResponse("Email atau password salah ", 401);
        }

        $user = Auth::user();

        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            "user" => $user,
            "token" => $token
        ], 'User berhasil login');
    }

    /**
     * Logout
     *
     * Hapus token yang sedang aktif.
     *
     * @authenticated
     */

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(null, 'User berhasil logout', 200);
    }



    /**
     * Profile user
     *
     * Ambil data user yang sedang login.
     *
     * @authenticated
     */

    public function me(Request $request){
        return $this->successResponse($request->user(), 'Data user berhasil diambil');

    }


}
