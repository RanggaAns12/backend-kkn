<?php

namespace App\Repositories\Eloquent;

use App\Models\CoreValue;
use App\Repositories\Contracts\CoreValueRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CoreValueRepository implements CoreValueRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return CoreValue::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?CoreValue
    {
        return CoreValue::find($id);
    }

    public function create(array $data): CoreValue
    {
        return CoreValue::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = CoreValue::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = CoreValue::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
