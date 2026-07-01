<?php

namespace App\Repositories\Eloquent;

use App\Models\WhyChooseUs;
use App\Repositories\Contracts\WhyChooseUsRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class WhyChooseUsRepository implements WhyChooseUsRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return WhyChooseUs::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?WhyChooseUs
    {
        return WhyChooseUs::find($id);
    }

    public function create(array $data): WhyChooseUs
    {
        return WhyChooseUs::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = WhyChooseUs::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = WhyChooseUs::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
