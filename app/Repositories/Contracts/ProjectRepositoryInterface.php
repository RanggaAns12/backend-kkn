<?php

namespace App\Repositories\Contracts;

use App\Models\Project;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProjectRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, bool $onlyPublished = false, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Project;

    public function findBySlug(string $slug): ?Project;

    public function create(array $data): Project;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function syncGalleries(int $id, array $galleries): void;
}
