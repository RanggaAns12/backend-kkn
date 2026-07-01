<?php

namespace App\Repositories\Contracts;

use App\Models\MediaFolder;
use Illuminate\Pagination\LengthAwarePaginator;

interface MediaFolderRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?MediaFolder;

    public function create(array $data): MediaFolder;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
