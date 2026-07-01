<?php

namespace App\Repositories\Eloquent;

use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ServiceRepository implements ServiceRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10, bool $onlyActive = false, ?string $theme = null): LengthAwarePaginator
    {
        $query = Service::query();

        if (isset($theme)) {
            $query->ofTheme($theme);
        }

        if ($onlyActive) {
            $query->where('is_active', true);
        }

        return $query->latest()->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Service
    {
        // Digunakan oleh Nuxt 4 untuk melihat detail layanan berdasarkan URL
        return Service::where('slug', $slug)->first();
    }

    public function create(array $data): Service
    {
        // Generate otomatis slug dari title (contoh: "Pembuatan Web" -> "pembuatan-web")
        $data['slug'] = Str::slug($data['title']);

        return Service::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $service = Service::find($id);

        if (! $service) {
            return false;
        }

        // Jika title berubah, perbarui juga slug-nya
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        return $service->update($data);
    }

    public function delete(int $id): bool
    {
        $service = Service::find($id);

        if (! $service) {
            return false;
        }

        return $service->delete();
    }
}
