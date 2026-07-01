<?php

namespace App\Repositories\Eloquent;

use App\Models\ArticleCategory;
use App\Repositories\Contracts\ArticleCategoryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ArticleCategoryRepository implements ArticleCategoryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return ArticleCategory::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?ArticleCategory
    {
        return ArticleCategory::find($id);
    }

    public function create(array $data): ArticleCategory
    {
        return ArticleCategory::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = ArticleCategory::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = ArticleCategory::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
