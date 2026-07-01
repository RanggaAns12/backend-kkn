<?php

namespace App\Repositories\Eloquent;

use App\Models\CompanyStory;
use App\Repositories\Contracts\CompanyStoryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyStoryRepository implements CompanyStoryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return CompanyStory::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?CompanyStory
    {
        return CompanyStory::find($id);
    }

    public function create(array $data): CompanyStory
    {
        return CompanyStory::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = CompanyStory::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = CompanyStory::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
