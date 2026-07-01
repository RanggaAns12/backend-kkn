<?php

namespace App\Repositories\Eloquent;

use App\Models\SeoService;
use App\Repositories\Contracts\SeoServiceRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class SeoServiceRepository implements SeoServiceRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return SeoService::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?SeoService
    {
        return SeoService::find($id);
    }

    public function create(array $data): SeoService
    {
        return SeoService::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = SeoService::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = SeoService::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
