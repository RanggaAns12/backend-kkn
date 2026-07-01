<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTimelineRequest;
use App\Http\Requests\UpdateTimelineRequest;
use App\Services\TimelineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TimelineController extends Controller
{
    public function __construct(protected TimelineService $service) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->query('per_page', 10);

        return response()->json([
            'success' => true,
            'data' => $this->service->getAll($perPage, $request->query('theme')),
        ]);
    }

    public function store(StoreTimelineRequest $request): JsonResponse
    {
        $item = $this->service->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan.',
            'data' => $item,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = $this->service->getById($id);
        if (! $item) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update(UpdateTimelineRequest $request, int $id): JsonResponse
    {
        $item = $this->service->update($id, $request->validated());
        if (! $item) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui.'], 400);
        }

        return response()->json(['success' => true, 'message' => 'Berhasil diperbarui.']);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->delete($id);
        if (! $deleted) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus.'], 400);
        }

        return response()->json(['success' => true, 'message' => 'Berhasil dihapus.']);
    }
}
