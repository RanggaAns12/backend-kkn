<?php

namespace App\Repositories\Contracts;

use App\Models\HeroSection;
use Illuminate\Database\Eloquent\Collection;

interface HeroSectionRepositoryInterface
{
    public function getAll(bool $onlyActive = false, ?string $theme = null): Collection;

    public function findById(int $id): ?HeroSection;

    public function create(array $data): HeroSection;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
