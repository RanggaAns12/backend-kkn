<?php

namespace App\Repositories\Eloquent;

use App\Models\AboutSection;
use App\Repositories\Contracts\AboutSectionRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class AboutSectionRepository implements AboutSectionRepositoryInterface
{
    private const CACHE_KEY = 'global_about';

    public function getAbout(?string $theme = null): ?AboutSection
    {
        $cacheKey = self::CACHE_KEY . ($theme ? "_{$theme}" : '');
        return Cache::rememberForever($cacheKey, function () use ($theme) {
            if ($theme) {
                return AboutSection::ofTheme($theme)->first();
            }
            return AboutSection::first();
        });
    }

    public function updateOrCreate(array $data): AboutSection
    {
        $id = AboutSection::query()->value('id') ?? 1;

        $about = AboutSection::updateOrCreate(
            ['id' => $id],
            $data
        );

        Cache::forget(self::CACHE_KEY . '_fabrikasi');
        Cache::forget(self::CACHE_KEY . '_renovasi');
        Cache::forget(self::CACHE_KEY);

        return $about;
    }
}
