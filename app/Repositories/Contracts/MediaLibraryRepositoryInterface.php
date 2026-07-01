<?php

namespace App\Repositories\Contracts;

use App\Models\MediaLibrary;
use Illuminate\Pagination\LengthAwarePaginator;

interface MediaLibraryRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?MediaLibrary;

    public function create(array $data): MediaLibrary;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
