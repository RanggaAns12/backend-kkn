<?php

namespace App\Repositories\Contracts;

use App\Models\Faq;
use Illuminate\Pagination\LengthAwarePaginator;

interface FaqRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Faq;

    public function create(array $data): Faq;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
