<?php

use App\Http\Controllers\API\Admin\AboutSectionController;
use App\Http\Controllers\API\Admin\ArticleCategoryController;
// ==========================================
// IMPORT SEMUA CONTROLLER
// ==========================================

// 1. Public Controllers (Frontend & Auth)
use App\Http\Controllers\API\Admin\ArticleController;
use App\Http\Controllers\API\Admin\ClientController;
use App\Http\Controllers\API\Admin\CompanyGalleryController;
// 2. Admin Controllers (Protected)
use App\Http\Controllers\API\Admin\CompanyStatisticController;
use App\Http\Controllers\API\Admin\CompanyStoryController;
use App\Http\Controllers\API\Admin\ContactController;
use App\Http\Controllers\API\Admin\ContactMessageController;
use App\Http\Controllers\API\Admin\CoreValueController;
use App\Http\Controllers\API\Admin\DashboardController;
use App\Http\Controllers\API\Admin\FaqController;
use App\Http\Controllers\API\Admin\FeatureListController;
use App\Http\Controllers\API\Admin\FooterController;
use App\Http\Controllers\API\Admin\GeneralSettingController;
use App\Http\Controllers\API\Admin\HeroSectionController;
use App\Http\Controllers\API\Admin\MediaFolderController;
use App\Http\Controllers\API\Admin\MediaLibraryController;
use App\Http\Controllers\API\Admin\MissionController;
use App\Http\Controllers\API\Admin\NavigationMenuController;
use App\Http\Controllers\API\Admin\NewsletterSubscriberController;
use App\Http\Controllers\API\Admin\ProcessController;
use App\Http\Controllers\API\Admin\ProjectController;
use App\Http\Controllers\API\Admin\RelatedArticleController;
use App\Http\Controllers\API\Admin\SeoController;
use App\Http\Controllers\API\Admin\SeoServiceController;
use App\Http\Controllers\API\Admin\ServiceCategoryController;
use App\Http\Controllers\API\Admin\ServiceController;
use App\Http\Controllers\API\Admin\ServiceGalleryController;
use App\Http\Controllers\API\Admin\SettingController;
use App\Http\Controllers\API\Admin\SocialMediaController;
use App\Http\Controllers\API\Admin\TagController;
use App\Http\Controllers\API\Admin\TestimonialController;
use App\Http\Controllers\API\Admin\TimelineController;
use App\Http\Controllers\API\Admin\VisionController;
use App\Http\Controllers\API\Admin\WhyChooseUsController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\LandingPageController;
use App\Http\Controllers\API\PublicMessageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/contact-message', [PublicMessageController::class, 'store']); // Mengirim pesan dari pengunjung
});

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

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Auto-generated routes
        Route::apiResource('why-choose-uss', WhyChooseUsController::class);
        Route::apiResource('company-statistics', CompanyStatisticController::class);
        Route::apiResource('processs', ProcessController::class);
        Route::apiResource('clients', ClientController::class);
        Route::apiResource('testimonials', TestimonialController::class);
        Route::apiResource('faqs', FaqController::class);
        Route::apiResource('company-stories', CompanyStoryController::class);
        Route::apiResource('visions', VisionController::class);
        Route::apiResource('missions', MissionController::class);
        Route::apiResource('timelines', TimelineController::class);
        Route::apiResource('core-values', CoreValueController::class);
        Route::apiResource('company-galleries', CompanyGalleryController::class);
        Route::apiResource('service-categories', ServiceCategoryController::class);
        Route::apiResource('feature-lists', FeatureListController::class);
        Route::apiResource('service-galleries', ServiceGalleryController::class);
        Route::apiResource('seo-services', SeoServiceController::class);
        Route::apiResource('article-categories', ArticleCategoryController::class);
        Route::apiResource('tags', TagController::class);
        Route::apiResource('articles', ArticleController::class);
        Route::apiResource('related-articles', RelatedArticleController::class);
        Route::apiResource('newsletter-subscribers', NewsletterSubscriberController::class);
        Route::apiResource('media-folders', MediaFolderController::class);
        Route::apiResource('media-libraries', MediaLibraryController::class);
        Route::apiResource('general-settings', GeneralSettingController::class);
        Route::apiResource('seos', SeoController::class);
        Route::apiResource('social-medias', SocialMediaController::class);
        Route::apiResource('footers', FooterController::class);
        Route::apiResource('navigation-menus', NavigationMenuController::class);

        // Project & Portfolio
        Route::apiResource('projects', ProjectController::class);

        // 6. Pesan Masuk dari Pengunjung
        Route::post('/messages/bulk-action', [ContactMessageController::class, 'bulkAction']);
        Route::get('/messages/statistics', [ContactMessageController::class, 'statistics']);
        Route::get('/messages/unread-count', [ContactMessageController::class, 'unreadCount']);
        Route::get('/messages', [ContactMessageController::class, 'index']);
        Route::post('/messages/{id}/reply', [ContactMessageController::class, 'reply']);
        Route::get('/messages/{id}', [ContactMessageController::class, 'show']);
        Route::put('/messages/{id}', [ContactMessageController::class, 'update']);
        Route::patch('/messages/{id}', [ContactMessageController::class, 'update']);
        Route::delete('/messages/{id}', [ContactMessageController::class, 'destroy']);

    });
});
