<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Service;

interface ServiceRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, bool $onlyActive = false): LengthAwarePaginator;
    public function findBySlug(string $slug): ?Service;
    public function create(array $data): Service;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}