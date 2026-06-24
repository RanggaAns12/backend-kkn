<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ==========================================
// IMPORT SEMUA CONTROLLER
// ==========================================

// 1. Public Controllers (Frontend & Auth)
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\LandingPageController;
use App\Http\Controllers\API\PublicMessageController;

// 2. Admin Controllers (Protected)
use App\Http\Controllers\API\Admin\SettingController;
use App\Http\Controllers\API\Admin\HeroSectionController;
use App\Http\Controllers\API\Admin\AboutSectionController;
use App\Http\Controllers\API\Admin\ServiceController;
use App\Http\Controllers\API\Admin\ContactController;
use App\Http\Controllers\API\Admin\ContactMessageController;


// ==========================================
// RUTE PUBLIK (Tidak Butuh Token)
// ==========================================

// Otentikasi (Dibatasi 5x percobaan per menit untuk keamanan)
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Endpoint untuk Frontend Nuxt 4
Route::get('/landing-page', [LandingPageController::class, 'index']); // Mengambil semua data untuk beranda
Route::post('/contact-message', [PublicMessageController::class, 'store']); // Mengirim pesan dari pengunjung


// ==========================================
// RUTE TERPROTEKSI (Wajib Bawa Token Sanctum)
// ==========================================
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth & Profile
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // ------------------------------------------
    // AREA ADMIN PANEL (Prefix: /api/admin/...)
    // ------------------------------------------
    Route::prefix('admin')->group(function () {
        
        // 1. Pengaturan Website (Single Data)
        Route::get('/settings', [SettingController::class, 'index']);
        Route::post('/settings', [SettingController::class, 'store']);

        // 2. Tentang Kami (Single Data)
        Route::get('/about', [AboutSectionController::class, 'index']);
        Route::post('/about', [AboutSectionController::class, 'store']);

        // 3. Kontak Perusahaan (Single Data)
        Route::get('/contact', [ContactController::class, 'index']);
        Route::post('/contact', [ContactController::class, 'store']);

        // 4. Hero Section (CRUD Penuh)
        // Ini otomatis membuat rute GET, POST, GET {id}, PUT/PATCH {id}, DELETE {id}
        Route::apiResource('hero-sections', HeroSectionController::class);

        // 5. Layanan Kami (CRUD Penuh)
        Route::apiResource('services', ServiceController::class);

        // 6. Pesan Masuk dari Pengunjung
        // PENTING: Rute spesifik 'unread-count' harus berada di ATAS rute dinamis '{id}'
        Route::get('/messages/unread-count', [ContactMessageController::class, 'unreadCount']);
        Route::get('/messages', [ContactMessageController::class, 'index']);
        Route::get('/messages/{id}', [ContactMessageController::class, 'show']);
        Route::delete('/messages/{id}', [ContactMessageController::class, 'destroy']);
        
    });
});