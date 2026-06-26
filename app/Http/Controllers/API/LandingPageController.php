<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\LandingPageFacadeService;
use Illuminate\Http\JsonResponse;

class LandingPageController extends Controller
{
    public function __construct(
        private LandingPageFacadeService $landingPageService
    ) {}

    /**
     * Mengambil semua data untuk halaman beranda.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->landingPageService->getHomeData(),
        ]);
    }
}
