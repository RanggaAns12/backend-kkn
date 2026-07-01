<?php

namespace App\Repositories\Contracts;

use App\Models\SocialMedia;
use Illuminate\Pagination\LengthAwarePaginator;

interface SocialMediaRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?SocialMedia;

    public function create(array $data): SocialMedia;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
