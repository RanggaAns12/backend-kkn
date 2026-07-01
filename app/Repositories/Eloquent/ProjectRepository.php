<?php

namespace App\Repositories\Eloquent;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, bool $onlyPublished = false, ?string $theme = null): LengthAwarePaginator
    {
        $query = Project::query()->with('galleries');

        if ($onlyPublished) {
            $query->where('status', 'published');
        }

        return $query->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Project
    {
        return Project::with('galleries')->find($id);
    }

    public function findBySlug(string $slug): ?Project
    {
        return Project::with('galleries')->where('slug', $slug)->first();
    }

    public function create(array $data): Project
    {
        return Project::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $project = Project::find($id);
        if (! $project) {
            return false;
        }

        return $project->update($data);
    }

    public function delete(int $id): bool
    {
        $project = Project::find($id);
        if (! $project) {
            return false;
        }

        return $project->delete();
    }

    public function syncGalleries(int $id, array $galleries): void
    {
        $project = Project::find($id);
        if (! $project) {
            return;
        }

        // Remove old ones not in array
        $keptIds = collect($galleries)->pluck('id')->filter()->toArray();
        $project->galleries()->whereNotIn('id', $keptIds)->delete();

        foreach ($galleries as $index => $gallery) {
            if (isset($gallery['id']) && $gallery['id']) {
                $project->galleries()->where('id', $gallery['id'])->update([
                    'image' => $gallery['image'],
                    'alt_text' => $gallery['alt_text'] ?? null,
                    'caption' => $gallery['caption'] ?? null,
                    'order' => $index,
                ]);
            } else {
                $project->galleries()->create([
                    'image' => $gallery['image'],
                    'alt_text' => $gallery['alt_text'] ?? null,
                    'caption' => $gallery['caption'] ?? null,
                    'order' => $index,
                ]);
            }
        }
    }
}
