<?php

namespace App\Repositories\Eloquent;

use App\Models\RelatedArticle;
use App\Repositories\Contracts\RelatedArticleRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class RelatedArticleRepository implements RelatedArticleRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return RelatedArticle::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?RelatedArticle
    {
        return RelatedArticle::find($id);
    }

    public function create(array $data): RelatedArticle
    {
        return RelatedArticle::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = RelatedArticle::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = RelatedArticle::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
