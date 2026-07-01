<?php

namespace App\Repositories\Contracts;

use App\Models\CoreValue;
use Illuminate\Pagination\LengthAwarePaginator;

interface CoreValueRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?CoreValue;

    public function create(array $data): CoreValue;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
