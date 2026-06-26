<?php

namespace App\Repositories\Eloquent;

use App\Models\Setting;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class SettingRepository implements SettingRepositoryInterface
{
    private const CACHE_KEY = 'global_setting';

    public function getSetting(): ?Setting
    {
        // 1. Caching: Menghindari pemanggilan query DB berulang di setiap request Nuxt 4
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return Setting::first();
        });
    }

    public function updateOrCreate(array $data): Setting
    {
        // Menggunakan value('id') lebih hemat memori daripada first() karena tidak meload full model
        $id = Setting::query()->value('id') ?? 1;

        // 2. Atomicity & Race Condition Prevention
        // Menggunakan updateOrCreate bawaan Eloquent yang aman dari race condition
        // berkat constraint Unique ID database.
        $setting = Setting::updateOrCreate(
            ['id' => $id],
            $data
        );

        // 3. Cache Invalidation: Hapus cache agar sinkron dengan data terbaru
        Cache::forget(self::CACHE_KEY);

        return $setting;
    }
}
