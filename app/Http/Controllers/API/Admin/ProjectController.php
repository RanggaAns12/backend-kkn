<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->query('per_page', 10);
        $onlyPublished = $request->query('published', false) === 'true';
        $projects = $this->projectService->getAllProjects($perPage, $onlyPublished);

        return response()->json([
            'success' => true,
            'data' => $projects,
        ]);
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = $this->projectService->createProject($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil ditambahkan.',
            'data' => $project,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $project = $this->projectService->getProjectById($id);

        if (! $project) {
            return response()->json(['success' => false, 'message' => 'Project tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $project,
        ]);
    }

    public function update(UpdateProjectRequest $request, int $id): JsonResponse
    {
        $project = $this->projectService->updateProject($id, $request->validated());

        if (! $project) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui atau Project tidak ditemukan.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil diperbarui.',
            'data' => $project,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->projectService->deleteProject($id);

        if (! $deleted) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus atau Project tidak ditemukan.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil dihapus.',
        ]);
    }
}
