<?php

namespace App\Repositories\Contracts;

use App\Models\Footer;
use Illuminate\Pagination\LengthAwarePaginator;

interface FooterRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Footer;

    public function create(array $data): Footer;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
