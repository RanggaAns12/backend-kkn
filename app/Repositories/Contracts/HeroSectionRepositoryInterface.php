<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use App\Models\HeroSection;

interface HeroSectionRepositoryInterface
{
    public function getAll(bool $onlyActive = false): Collection;
    public function findById(int $id): ?HeroSection;
    public function create(array $data): HeroSection;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}