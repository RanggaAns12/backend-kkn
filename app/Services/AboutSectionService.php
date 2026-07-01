<?php

namespace App\Services;

use App\Repositories\Contracts\AboutSectionRepositoryInterface;

class AboutSectionService
{
    public function __construct(protected AboutSectionRepositoryInterface $repository) {}

    public function getAll($perPage = 10, ?string $theme = null) {
        return $this->repository->getAllPaginated($perPage, false, $theme);
    }

    public function getById(int $id) {
        return $this->repository->findById($id);
    }

    public function create(array $data) {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data) {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id) {
        return $this->repository->delete($id);
    }
}
