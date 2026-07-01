<?php

namespace App\Repositories\Contracts;

use App\Models\Testimonial;
use Illuminate\Pagination\LengthAwarePaginator;

interface TestimonialRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator;

    public function findById(int $id): ?Testimonial;

    public function create(array $data): Testimonial;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
