<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Repositories\Contracts\HeroSectionRepositoryInterface;

class HeroSectionController extends Controller
{
    public function __construct(
        private HeroSectionRepositoryInterface $heroRepo
    ) {}

    /**
     * Menampilkan semua data Hero Section (baik yang aktif maupun tidak).
     */
    public function index(): JsonResponse
    {
        // Untuk Admin, tampilkan semuanya (onlyActive = false)
        $heroes = $this->heroRepo->getAll(onlyActive: false);

        return response()->json([
            'success' => true,
            'data' => $heroes
        ]);
    }

    /**
     * Menyimpan Hero Section baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'headline' => ['required', 'string', 'max:255'],
            'sub_headline' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'string'], // Jika ada video, tambahkan 'video_path' sesuai hasil review AI sebelumnya
            'is_active' => ['boolean'],
        ]);

        $validated['updated_by'] = $request->user()->id;

        $hero = $this->heroRepo->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Hero Section berhasil ditambahkan.',
            'data' => $hero
        ], 201);
    }

    /**
     * Menampilkan detail satu Hero Section.
     */
    public function show(int $id): JsonResponse
    {
        $hero = $this->heroRepo->findById($id);

        if (!$hero) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $hero
        ]);
    }

    /**
     * Memperbarui Hero Section yang sudah ada.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'headline' => ['sometimes', 'required', 'string', 'max:255'],
            'sub_headline' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['updated_by'] = $request->user()->id;

        $updated = $this->heroRepo->update($id, $validated);

        if (!$updated) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui atau data tidak ditemukan.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Hero Section berhasil diperbarui.'
        ]);
    }

    /**
     * Menghapus Hero Section.
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->heroRepo->delete($id);

        if (!$deleted) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus atau data tidak ditemukan.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Hero Section berhasil dihapus.'
        ]);
    }
}