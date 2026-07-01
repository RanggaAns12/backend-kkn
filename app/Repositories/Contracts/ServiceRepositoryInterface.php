<?php

namespace App\Repositories\Contracts;

use App\Models\Service;
use Illuminate\Pagination\LengthAwarePaginator;

interface ServiceRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, bool $onlyActive = false, ?string $theme = null): LengthAwarePaginator;

    public function findBySlug(string $slug): ?Service;

    public function create(array $data): Service;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
