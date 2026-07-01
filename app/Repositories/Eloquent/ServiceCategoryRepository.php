<?php

namespace App\Repositories\Eloquent;

use App\Models\ServiceCategory;
use App\Repositories\Contracts\ServiceCategoryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ServiceCategoryRepository implements ServiceCategoryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return ServiceCategory::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?ServiceCategory
    {
        return ServiceCategory::find($id);
    }

    public function create(array $data): ServiceCategory
    {
        return ServiceCategory::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = ServiceCategory::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = ServiceCategory::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
