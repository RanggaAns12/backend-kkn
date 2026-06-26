<?php

namespace App\Repositories\Eloquent;

use App\Models\ContactMessage;
use App\Repositories\Contracts\ContactMessageRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactMessageRepository implements ContactMessageRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        // Tampilkan pesan terbaru di paling atas
        return ContactMessage::latest()->paginate($perPage);
    }

    public function findById(int $id): ?ContactMessage
    {
        return ContactMessage::find($id);
    }

    public function create(array $data): ContactMessage
    {
        // Fungsi ini akan dipanggil oleh API Publik (Frontend Nuxt 4)
        return ContactMessage::create($data);
    }

    public function markAsRead(int $id): bool
    {
        $message = $this->findById($id);

        if (! $message) {
            return false;
        }

        return $message->update(['is_read' => true]);
    }

    public function delete(int $id): bool
    {
        $message = $this->findById($id);

        if (! $message) {
            return false;
        }

        return $message->delete();
    }

    public function getUnreadCount(): int
    {
        // Berguna untuk menampilkan badge notifikasi di Admin Panel
        return ContactMessage::where('is_read', false)->count();
    }
}
