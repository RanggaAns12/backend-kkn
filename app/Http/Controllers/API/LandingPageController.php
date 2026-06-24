<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Services\ThemeService;

// Import semua Interface Repository yang dibutuhkan
use App\Repositories\Contracts\SettingRepositoryInterface;
use App\Repositories\Contracts\HeroSectionRepositoryInterface;
use App\Repositories\Contracts\AboutSectionRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\ContactRepositoryInterface;

class LandingPageController extends Controller
{
    public function __construct(
        private SettingRepositoryInterface $settingRepo,
        private HeroSectionRepositoryInterface $heroRepo,
        private AboutSectionRepositoryInterface $aboutRepo,
        private ServiceRepositoryInterface $serviceRepo,
        private ContactRepositoryInterface $contactRepo,
        private ThemeService $themeService
    ) {}

    /**
     * Mengambil semua data untuk halaman beranda.
     */
    public function index(): JsonResponse
    {
        // Controller murni hanya mengatur aliran data (Thin Controller)
        return response()->json([
            'success' => true,
            'data' => [
                'nuansa_saat_ini' => $this->themeService->getCurrentTheme(),
                'setting' => $this->settingRepo->getSetting(),
                'hero_sections' => $this->heroRepo->getAll(onlyActive: true),
                'about' => $this->aboutRepo->getAbout(),
                'services' => $this->serviceRepo->getAllPaginated(perPage: 6, onlyActive: true),
                'contact' => $this->contactRepo->getContact(),
            ]
        ]);
    }
}