<?php

namespace App\Repositories\Contracts;

use App\Models\SeoService;
use Illuminate\Pagination\LengthAwarePaginator;

interface SeoServiceRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?SeoService;

    public function create(array $data): SeoService;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
