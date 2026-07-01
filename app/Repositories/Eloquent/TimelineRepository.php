<?php

namespace App\Repositories\Eloquent;

use App\Models\Timeline;
use App\Repositories\Contracts\TimelineRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class TimelineRepository implements TimelineRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return Timeline::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Timeline
    {
        return Timeline::find($id);
    }

    public function create(array $data): Timeline
    {
        return Timeline::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = Timeline::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = Timeline::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
