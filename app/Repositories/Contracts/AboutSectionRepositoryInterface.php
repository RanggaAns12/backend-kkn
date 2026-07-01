<?php

namespace App\Repositories\Contracts;

use App\Models\AboutSection;

interface AboutSectionRepositoryInterface
{
    public function getAbout(?string $theme = null): ?AboutSection;

    public function updateOrCreate(array $data): AboutSection;
}
