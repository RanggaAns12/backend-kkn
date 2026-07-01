<?php

namespace App\Services;

use App\Repositories\Contracts\NewsletterSubscriberRepositoryInterface;

class NewsletterSubscriberService
{
    public function __construct(protected NewsletterSubscriberRepositoryInterface $repository) {}

    public function getAll(int $perPage = 10)
    {
        return $this->repository->getAllPaginated($perPage, false, $theme);
    }

    public function getById(int $id)
    {
        return $this->repository->findById($id);
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        $this->repository->update($id, $data);

        return $this->getById($id);
    }

    public function delete(int $id)
    {
        return $this->repository->delete($id);
    }
}
