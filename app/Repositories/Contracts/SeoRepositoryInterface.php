<?php

namespace App\Repositories\Contracts;

use App\Models\Seo;
use Illuminate\Pagination\LengthAwarePaginator;

interface SeoRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ?Seo;

    public function create(array $data): Seo;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
