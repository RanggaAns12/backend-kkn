<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

// Import semua Interface Repository yang dibutuhkan
use App\Repositories\Contracts\SettingRepositoryInterface;
use App\Repositories\Contracts\HeroSectionRepositoryInterface;
use App\Repositories\Contracts\AboutSectionRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\ContactRepositoryInterface;

class LandingPageController extends Controller
{
    /**
     * Injeksi otomatis menggunakan Constructor Property Promotion (PHP 8+)
     */
    public function __construct(
        private SettingRepositoryInterface $settingRepo,
        private HeroSectionRepositoryInterface $heroRepo,
        private AboutSectionRepositoryInterface $aboutRepo,
        private ServiceRepositoryInterface $serviceRepo,
        private ContactRepositoryInterface $contactRepo
    ) {}

    /**
     * Mengambil semua data untuk halaman beranda.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'setting' => $this->settingRepo->getSetting(),
                // Hanya ambil banner yang statusnya aktif (is_active = true)
                'hero_sections' => $this->heroRepo->getAll(onlyActive: true),
                'about' => $this->aboutRepo->getAbout(),
                // Ambil layanan yang aktif, batasi misal 6 untuk di beranda
                'services' => $this->serviceRepo->getAllPaginated(perPage: 6, onlyActive: true),
                'contact' => $this->contactRepo->getContact(),
            ]
        ]);
    }
}