<?php

namespace App\Repositories\Eloquent;

use App\Models\CompanyStatistic;
use App\Repositories\Contracts\CompanyStatisticRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyStatisticRepository implements CompanyStatisticRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return CompanyStatistic::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?CompanyStatistic
    {
        return CompanyStatistic::find($id);
    }

    public function create(array $data): CompanyStatistic
    {
        return CompanyStatistic::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = CompanyStatistic::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = CompanyStatistic::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
