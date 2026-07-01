<?php

namespace App\Repositories\Contracts;

use App\Models\CompanyGallery;
use Illuminate\Pagination\LengthAwarePaginator;

interface CompanyGalleryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?CompanyGallery;

    public function create(array $data): CompanyGallery;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
