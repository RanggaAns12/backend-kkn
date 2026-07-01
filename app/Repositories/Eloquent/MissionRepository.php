<?php

namespace App\Repositories\Eloquent;

use App\Models\Mission;
use App\Repositories\Contracts\MissionRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class MissionRepository implements MissionRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return Mission::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Mission
    {
        return Mission::find($id);
    }

    public function create(array $data): Mission
    {
        return Mission::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = Mission::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = Mission::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
