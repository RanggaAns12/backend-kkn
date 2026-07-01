<?php

namespace App\Repositories\Contracts;

use App\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;

interface ArticleRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Article;

    public function create(array $data): Article;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
