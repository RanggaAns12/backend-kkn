<?php

namespace App\Repositories\Contracts;

use App\Models\Mission;
use Illuminate\Pagination\LengthAwarePaginator;

interface MissionRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Mission;

    public function create(array $data): Mission;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
