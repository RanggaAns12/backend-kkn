<?php

namespace App\Repositories\Eloquent;

use App\Models\FeatureList;
use App\Repositories\Contracts\FeatureListRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class FeatureListRepository implements FeatureListRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return FeatureList::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?FeatureList
    {
        return FeatureList::find($id);
    }

    public function create(array $data): FeatureList
    {
        return FeatureList::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = FeatureList::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = FeatureList::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
