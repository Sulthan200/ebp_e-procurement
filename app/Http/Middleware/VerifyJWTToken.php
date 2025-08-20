<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT; // Pastikan Anda sudah menginstal Firebase JWT di Laravel
use Illuminate\Http\Request;

class VerifyJWTToken
{
    public function handle(Request $request, Closure $next)
    {
        // Ambil token dari header Authorization
        if (!$token = $request->bearerToken()) {
            return response()->json(['error' => 'Unauthorized'], 401); // Token tidak ditemukan
        }

        try {
            // Dekode token menggunakan kunci JWT_SECRET yang ada di file .env
            $user = JWT::decode($token, env('JWT_SECRET'), ['HS256']);
            // Tambahkan user ke request attributes agar bisa diakses di controller
            $request->attributes->add(['user' => $user]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unauthorized'], 401); // Token tidak valid
        }

        return $next($request); // Lanjutkan ke proses selanjutnya
    }
}
