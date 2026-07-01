<?php

namespace App\Repositories\Contracts;

use App\Models\Process;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProcessRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Process;

    public function create(array $data): Process;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
