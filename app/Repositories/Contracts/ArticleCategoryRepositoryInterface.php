<?php

namespace App\Repositories\Contracts;

use App\Models\ArticleCategory;
use Illuminate\Pagination\LengthAwarePaginator;

interface ArticleCategoryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?ArticleCategory;

    public function create(array $data): ArticleCategory;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
