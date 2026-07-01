<?php

namespace App\Repositories\Eloquent;

use App\Models\Vision;
use App\Repositories\Contracts\VisionRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class VisionRepository implements VisionRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return Vision::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Vision
    {
        return Vision::find($id);
    }

    public function create(array $data): Vision
    {
        return Vision::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = Vision::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = Vision::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
