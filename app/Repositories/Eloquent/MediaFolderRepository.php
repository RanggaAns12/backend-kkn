<?php

namespace App\Repositories\Eloquent;

use App\Models\MediaFolder;
use App\Repositories\Contracts\MediaFolderRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class MediaFolderRepository implements MediaFolderRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return MediaFolder::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?MediaFolder
    {
        return MediaFolder::find($id);
    }

    public function create(array $data): MediaFolder
    {
        return MediaFolder::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = MediaFolder::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = MediaFolder::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
