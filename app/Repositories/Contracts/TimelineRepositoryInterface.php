<?php

namespace App\Repositories\Contracts;

use App\Models\Timeline;
use Illuminate\Pagination\LengthAwarePaginator;

interface TimelineRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Timeline;

    public function create(array $data): Timeline;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
