<?php

namespace App\Repositories\Contracts;

use App\Models\ServiceCategory;
use Illuminate\Pagination\LengthAwarePaginator;

interface ServiceCategoryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?ServiceCategory;

    public function create(array $data): ServiceCategory;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
