<?php

namespace App\Repositories\Contracts;

use App\Models\Setting;

interface SettingRepositoryInterface
{
    public function getSetting(): ?Setting;

    public function updateOrCreate(array $data): Setting;
}
