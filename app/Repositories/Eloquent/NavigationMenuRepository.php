<?php

namespace App\Repositories\Eloquent;

use App\Models\NavigationMenu;
use App\Repositories\Contracts\NavigationMenuRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class NavigationMenuRepository implements NavigationMenuRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, ?string $theme = null): LengthAwarePaginator
    {
        return NavigationMenu::query()->latest()->paginate($perPage);
    }

    public function findById(int $id): ?NavigationMenu
    {
        return NavigationMenu::find($id);
    }

    public function create(array $data): NavigationMenu
    {
        return NavigationMenu::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = NavigationMenu::find($id);
        if (! $item) {
            return false;
        }

        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = NavigationMenu::find($id);
        if (! $item) {
            return false;
        }

        return $item->delete();
    }
}
