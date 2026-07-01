<?php

namespace App\Repositories\Eloquent;

use App\Models\SocialMedia;
use App\Repositories\Contracts\SocialMediaRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class SocialMediaRepository implements SocialMediaRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return SocialMedia::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?SocialMedia
    {
        return SocialMedia::find($id);
    }

    public function create(array $data): SocialMedia
    {
        return SocialMedia::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = SocialMedia::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = SocialMedia::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
