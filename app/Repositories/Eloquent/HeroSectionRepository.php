<?php

namespace App\Repositories\Eloquent;

use App\Models\HeroSection;
use App\Repositories\Contracts\HeroSectionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class HeroSectionRepository implements HeroSectionRepositoryInterface
{
    private const CACHE_KEY_ACTIVE = 'hero_sections_active';

    public function getAll(bool $onlyActive = false, ?string $theme = null): Collection
    {
        // Cache khusus untuk data aktif yang sering dipanggil Frontend Nuxt
        if ($onlyActive) {
            $cacheKey = self::CACHE_KEY_ACTIVE . ($theme ? "_{$theme}" : '');
            return Cache::rememberForever($cacheKey, function () use ($theme) {
                $query = HeroSection::where('is_active', true);
                if ($theme) {
                    $query->ofTheme($theme);
                }
                return $query->latest()->get();
            });
        }

        $query = HeroSection::query();
        if ($theme) {
            $query->ofTheme($theme);
        }
        return $query->latest()->get();
    }

    public function findById(int $id): ?HeroSection
    {
        return HeroSection::find($id);
    }

    public function create(array $data): HeroSection
    {
        $hero = HeroSection::create($data);
        Cache::forget(self::CACHE_KEY_ACTIVE . '_fabrikasi');
        Cache::forget(self::CACHE_KEY_ACTIVE . '_renovasi');
        Cache::forget(self::CACHE_KEY_ACTIVE);

        return $hero;
    }

    public function update(int $id, array $data): bool
    {
        $hero = $this->findById($id);

        if (! $hero) {
            return false;
        }

        $updated = $hero->update($data);
        Cache::forget(self::CACHE_KEY_ACTIVE . '_fabrikasi');
        Cache::forget(self::CACHE_KEY_ACTIVE . '_renovasi');
        Cache::forget(self::CACHE_KEY_ACTIVE);

        return $updated;
    }

    public function delete(int $id): bool
    {
        $hero = $this->findById($id);

        if (! $hero) {
            return false;
        }

        $deleted = $hero->delete();
        Cache::forget(self::CACHE_KEY_ACTIVE);

        return $deleted;
    }
}
