<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Repositories\Contracts\AboutSectionRepositoryInterface;

class AboutSectionController extends Controller
{
    public function __construct(
        private AboutSectionRepositoryInterface $aboutRepo
    ) {}

    /**
     * Menampilkan data Tentang Kami ke Admin Panel.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->aboutRepo->getAbout()
        ]);
    }

    /**
     * Menyimpan atau memperbarui data Tentang Kami.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string'],
            'detailed_description' => ['required', 'string'],
            'image_path' => ['nullable', 'string'],
        ]);

        // Sisipkan ID Admin yang terakhir mengubah data
        $validated['updated_by'] = $request->user()->id;

        $about = $this->aboutRepo->updateOrCreate($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data Tentang Kami berhasil disimpan.',
            'data' => $about
        ]);
    }
}