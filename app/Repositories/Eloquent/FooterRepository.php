<?php

namespace App\Repositories\Eloquent;

use App\Models\Footer;
use App\Repositories\Contracts\FooterRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class FooterRepository implements FooterRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return Footer::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Footer
    {
        return Footer::find($id);
    }

    public function create(array $data): Footer
    {
        return Footer::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = Footer::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = Footer::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
