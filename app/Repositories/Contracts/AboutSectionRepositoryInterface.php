<?php

namespace App\Repositories\Contracts;

use App\Models\AboutSection;

interface AboutSectionRepositoryInterface
{
    public function getAbout(): ?AboutSection;

    public function updateOrCreate(array $data): AboutSection;
}
