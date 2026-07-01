<?php

namespace App\Repositories\Contracts;

use App\Models\RelatedArticle;
use Illuminate\Pagination\LengthAwarePaginator;

interface RelatedArticleRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?RelatedArticle;

    public function create(array $data): RelatedArticle;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
