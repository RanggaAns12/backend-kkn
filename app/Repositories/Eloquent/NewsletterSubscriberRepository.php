<?php

namespace App\Repositories\Eloquent;

use App\Models\NewsletterSubscriber;
use App\Repositories\Contracts\NewsletterSubscriberRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsletterSubscriberRepository implements NewsletterSubscriberRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return NewsletterSubscriber::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?NewsletterSubscriber
    {
        return NewsletterSubscriber::find($id);
    }

    public function create(array $data): NewsletterSubscriber
    {
        return NewsletterSubscriber::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = NewsletterSubscriber::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = NewsletterSubscriber::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
