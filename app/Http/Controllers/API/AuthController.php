<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * REGISTER: Registrasi user baru
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'username' => $request->validated('username'),
            'password' => Hash::make($request->validated('password')),
        ]);

        // Pengamanan Ekstra Token: Menyematkan IP dan User Agent pada nama Token
        $tokenName = Str::limit(sprintf('%s | %s', $request->ip(), $request->userAgent() ?? 'Unknown Device'), 250);
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'data' => [
                'user' => new UserResource($user),
                'access_token' => $token,
                'token_type' => 'Bearer',
            ],
        ], 201);
    }

    /**
     * LOGIN: Otentikasi user dengan mitigasi Timing Attack
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('username', $request->validated('username'))->first();

        // Dummy hash (Bcrypt) untuk mitigasi Timing Attack jika user tidak ditemukan
        $dummyHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

        // Pengecekan hash harus selalu dieksekusi agar tidak terjadi short-circuit 
        // yang membocorkan waktu respons (mencegah enumerasi username).
        $isPasswordValid = Hash::check($request->validated('password'), $user ? $user->password : $dummyHash);

        if (! $user || ! $isPasswordValid) {
            throw ValidationException::withMessages([
                'username' => ['Username atau password yang Anda masukkan salah.'],
            ]);
        }

        // Hapus token lama untuk membatasi ke satu sesi (Session Control)
        $user->tokens()->delete();

        // Pengamanan Ekstra Token: Identifikasi sesi menggunakan IP dan User Agent
        $tokenName = Str::limit(sprintf('%s | %s', $request->ip(), $request->userAgent() ?? 'Unknown Device'), 250);
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'user' => new UserResource($user),
                'access_token' => $token,
                'token_type' => 'Bearer',
            ],
        ], 200);
    }

    /**
     * LOGOUT: Menghancurkan token aktif pada perangkat ini
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil, token telah dihancurkan',
            'data' => null,
        ], 200);
    }
}
