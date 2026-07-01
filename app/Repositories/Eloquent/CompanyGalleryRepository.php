<?php

namespace App\Repositories\Eloquent;

use App\Models\CompanyGallery;
use App\Repositories\Contracts\CompanyGalleryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyGalleryRepository implements CompanyGalleryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return CompanyGallery::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?CompanyGallery
    {
        return CompanyGallery::find($id);
    }

    public function create(array $data): CompanyGallery
    {
        return CompanyGallery::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = CompanyGallery::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = CompanyGallery::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
