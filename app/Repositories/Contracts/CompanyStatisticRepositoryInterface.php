<?php

namespace App\Repositories\Contracts;

use App\Models\CompanyStatistic;
use Illuminate\Pagination\LengthAwarePaginator;

interface CompanyStatisticRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?CompanyStatistic;

    public function create(array $data): CompanyStatistic;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
