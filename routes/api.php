<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Karyawan\PengajuanController;
use App\Http\Controllers\Api\User\AuthController;
use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\Api\Atasan\VerifikasiPengajuanController; // ✅ Tambahkan ini

Route::post('/login',  [AuthController::class, 'login']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user',    fn (Request $r) => $r->user());

    /* ---------- PENGADAAN (karyawan) ---------- */
    Route::get('/pengajuan',            [PengajuanController::class, 'index']);
    Route::post('/pengajuan',           [PengajuanController::class, 'store']);
    Route::get('/pengajuan/{id}',       [PengajuanController::class, 'show']);

    /* ---------- USER ---------- */
    Route::post('/upload-avatar',       [UserController::class, 'uploadAvatar']);

    /* ---------- VERIFIKASI PENGADAAN (atasan) ---------- */
    Route::get('/atasan/pengajuan', [VerifikasiPengajuanController::class, 'index']);
    Route::post('/atasan/pengajuan/{id}/verifikasi', [VerifikasiPengajuanController::class, 'verifikasi']);
});
