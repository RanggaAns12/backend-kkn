<?php

namespace App\Repositories\Eloquent;

use App\Models\Process;
use App\Repositories\Contracts\ProcessRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ProcessRepository implements ProcessRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return Process::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Process
    {
        return Process::find($id);
    }

    public function create(array $data): Process
    {
        return Process::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = Process::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = Process::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
