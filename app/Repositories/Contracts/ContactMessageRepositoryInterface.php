<?php

namespace App\Repositories\Contracts;

use App\Models\ContactMessage;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContactMessageRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ?ContactMessage;

    public function create(array $data): ContactMessage;

    public function markAsRead(int $id): bool;

    public function delete(int $id): bool;

    public function getUnreadCount(): int;
}
