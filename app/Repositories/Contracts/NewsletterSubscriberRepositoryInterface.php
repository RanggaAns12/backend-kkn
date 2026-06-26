<?php

namespace App\Repositories\Contracts;

use App\Models\NewsletterSubscriber;
use Illuminate\Pagination\LengthAwarePaginator;

interface NewsletterSubscriberRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ?NewsletterSubscriber;

    public function create(array $data): NewsletterSubscriber;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
