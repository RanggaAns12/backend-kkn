<?php

namespace App\Repositories\Contracts;

use App\Models\Tag;
use Illuminate\Pagination\LengthAwarePaginator;

interface TagRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Tag;

    public function create(array $data): Tag;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
