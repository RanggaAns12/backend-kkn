<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\ContactMessage;

interface ContactMessageRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator;
    public function findById(int $id): ?ContactMessage;
    public function create(array $data): ContactMessage;
    public function markAsRead(int $id): bool;
    public function delete(int $id): bool;
    public function getUnreadCount(): int;
}