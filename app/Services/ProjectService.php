<?php

namespace App\Services;

use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Support\Str;

class ProjectService
{
    protected $projectRepository;

    public function __construct(ProjectRepositoryInterface $projectRepository)
    {
        $this->projectRepository = $projectRepository;
    }

    public function getAllProjects($perPage = 10, $onlyPublished = false)
    {
        return $this->projectRepository->getAllPaginated($perPage, $onlyPublished);
    }

    public function getProjectById($id)
    {
        return $this->projectRepository->findById($id);
    }

    public function getProjectBySlug($slug)
    {
        return $this->projectRepository->findBySlug($slug);
    }

    public function createProject(array $data)
    {
        if (! isset($data['slug']) && isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $galleries = $data['galleries'] ?? [];
        unset($data['galleries']);

        $project = $this->projectRepository->create($data);

        if (! empty($galleries)) {
            $this->projectRepository->syncGalleries($project->id, $galleries);
        }

        return $this->getProjectById($project->id);
    }

    public function updateProject($id, array $data)
    {
        if (isset($data['name']) && ! isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $galleries = $data['galleries'] ?? null;
        if (isset($data['galleries'])) {
            unset($data['galleries']);
        }

        $this->projectRepository->update($id, $data);

        if ($galleries !== null) {
            $this->projectRepository->syncGalleries($id, $galleries);
        }

        return $this->getProjectById($id);
    }

    public function deleteProject($id)
    {
        return $this->projectRepository->delete($id);
    }
}
