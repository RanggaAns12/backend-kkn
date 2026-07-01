<?php

namespace App\Repositories\Contracts;

use App\Models\ContactMessage;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContactMessageRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ?ContactMessage;

    public function create(array $data): ContactMessage;

    public function update(int $id, array $data): ?ContactMessage;

    public function markAsRead(int $id): bool;

    public function delete(int $id): bool;

    public function bulkAction(array $ids, string $action, ?string $value = null): bool;

    public function getUnreadCount(): int;

    public function getStatistics(): array;
}
