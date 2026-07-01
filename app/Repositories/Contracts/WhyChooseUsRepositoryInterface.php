<?php

namespace App\Repositories\Contracts;

use App\Models\WhyChooseUs;
use Illuminate\Pagination\LengthAwarePaginator;

interface WhyChooseUsRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?WhyChooseUs;

    public function create(array $data): WhyChooseUs;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
