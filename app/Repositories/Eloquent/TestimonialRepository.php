<?php

namespace App\Repositories\Eloquent;

use App\Models\Testimonial;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class TestimonialRepository implements TestimonialRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return Testimonial::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Testimonial
    {
        return Testimonial::find($id);
    }

    public function create(array $data): Testimonial
    {
        return Testimonial::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = Testimonial::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = Testimonial::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
