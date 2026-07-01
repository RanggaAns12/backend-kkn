<?php

namespace App\Repositories\Eloquent;

use App\Models\MediaLibrary;
use App\Repositories\Contracts\MediaLibraryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class MediaLibraryRepository implements MediaLibraryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return MediaLibrary::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?MediaLibrary
    {
        return MediaLibrary::find($id);
    }

    public function create(array $data): MediaLibrary
    {
        return MediaLibrary::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = MediaLibrary::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = MediaLibrary::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
