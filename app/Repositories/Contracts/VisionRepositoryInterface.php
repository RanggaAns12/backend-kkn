<?php

namespace App\Repositories\Contracts;

use App\Models\Vision;
use Illuminate\Pagination\LengthAwarePaginator;

interface VisionRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Vision;

    public function create(array $data): Vision;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
