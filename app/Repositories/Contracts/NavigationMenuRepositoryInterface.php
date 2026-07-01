<?php

namespace App\Repositories\Contracts;

use App\Models\NavigationMenu;
use Illuminate\Pagination\LengthAwarePaginator;

interface NavigationMenuRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?NavigationMenu;

    public function create(array $data): NavigationMenu;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
