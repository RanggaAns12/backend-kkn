<?php

namespace App\Repositories\Contracts;

use App\Models\GeneralSetting;
use Illuminate\Pagination\LengthAwarePaginator;

interface GeneralSettingRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?GeneralSetting;

    public function create(array $data): GeneralSetting;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
