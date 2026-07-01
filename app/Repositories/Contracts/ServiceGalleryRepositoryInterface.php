<?php

namespace App\Repositories\Contracts;

use App\Models\ServiceGallery;
use Illuminate\Pagination\LengthAwarePaginator;

interface ServiceGalleryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?ServiceGallery;

    public function create(array $data): ServiceGallery;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
