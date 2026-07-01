<?php

namespace App\Repositories\Eloquent;

use App\Models\GeneralSetting;
use App\Repositories\Contracts\GeneralSettingRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class GeneralSettingRepository implements GeneralSettingRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return GeneralSetting::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?GeneralSetting
    {
        return GeneralSetting::find($id);
    }

    public function create(array $data): GeneralSetting
    {
        return GeneralSetting::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = GeneralSetting::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = GeneralSetting::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
