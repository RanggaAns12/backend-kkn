<?php

namespace App\Repositories\Eloquent;

use App\Models\ServiceGallery;
use App\Repositories\Contracts\ServiceGalleryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ServiceGalleryRepository implements ServiceGalleryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return ServiceGallery::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?ServiceGallery
    {
        return ServiceGallery::find($id);
    }

    public function create(array $data): ServiceGallery
    {
        return ServiceGallery::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = ServiceGallery::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = ServiceGallery::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
