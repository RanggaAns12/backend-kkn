<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct(
        private ServiceRepositoryInterface $serviceRepo
    ) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->query('per_page', 10);
        $services = $this->serviceRepo->getAllPaginated($perPage, onlyActive: false);

        return response()->json([
            'success' => true,
            'data' => $services,
        ]);
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        // Array validasi raksasa sudah disingkirkan dari Controller! (Thin Controller)
        $validated = $request->validated();
        $validated['created_by'] = $request->user()->id;

        $service = $this->serviceRepo->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Layanan baru berhasil ditambahkan.',
            'data' => $service,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $service = $this->serviceRepo->findById($id);

        if (! $service) {
            return response()->json(['success' => false, 'message' => 'Layanan tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $service,
        ]);
    }

    public function update(UpdateServiceRequest $request, int $id): JsonResponse
    {
        $updated = $this->serviceRepo->update($id, $request->validated());

        if (! $updated) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui atau Layanan tidak ditemukan.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil diperbarui.',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        // Todo IDOR Security: Di environment enterprise, hapus data wajib melewati Policy check,
        // contoh: $this->authorize('delete', $service);
        $deleted = $this->serviceRepo->delete($id);

        if (! $deleted) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus atau Layanan tidak ditemukan.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil dihapus.',
        ]);
    }
}
