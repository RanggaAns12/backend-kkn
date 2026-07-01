<?php

namespace App\Repositories\Eloquent;

use App\Models\Seo;
use App\Repositories\Contracts\SeoRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class SeoRepository implements SeoRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return Seo::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Seo
    {
        return Seo::find($id);
    }

    public function create(array $data): Seo
    {
        return Seo::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = Seo::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = Seo::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
