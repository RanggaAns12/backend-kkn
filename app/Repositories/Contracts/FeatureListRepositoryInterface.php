<?php

namespace App\Repositories\Contracts;

use App\Models\FeatureList;
use Illuminate\Pagination\LengthAwarePaginator;

interface FeatureListRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?FeatureList;

    public function create(array $data): FeatureList;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
