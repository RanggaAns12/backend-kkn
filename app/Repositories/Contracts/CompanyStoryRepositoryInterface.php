<?php

namespace App\Repositories\Contracts;

use App\Models\CompanyStory;
use Illuminate\Pagination\LengthAwarePaginator;

interface CompanyStoryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ?CompanyStory;

    public function create(array $data): CompanyStory;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
