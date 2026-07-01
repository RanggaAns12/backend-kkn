<?php

namespace App\Repositories\Eloquent;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Repositories\Contracts\ContactMessageRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactMessageRepository implements ContactMessageRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = ContactMessage::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        $sortField = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        
        $allowedSortFields = ['created_at', 'name', 'status', 'priority'];
        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        return $query->paginate($perPage);
    }

    public function findById(int $id): ?ContactMessage
    {
        return ContactMessage::find($id);
    }

    public function create(array $data): ContactMessage
    {
        return DB::transaction(function () use ($data) {
            if (isset($data['attachment']) && $data['attachment'] instanceof \Illuminate\Http\UploadedFile) {
                $path = $data['attachment']->store('attachments', 'public');
                $data['attachment_path'] = $path;
            }
            unset($data['attachment']);

            $message = ContactMessage::create($data);

            try {
                Mail::to('info@karyakarsa.co.id')->send(new ContactMessageReceived($message));
            } catch (\Exception $e) {
                Log::error('Failed to send notification email: ' . $e->getMessage());
            }

            Log::info("New contact message received from {$message->name} ({$message->email}). Subject: {$message->subject}");

            return $message;
        });
    }

    public function update(int $id, array $data): ?ContactMessage
    {
        $message = $this->findById($id);
        if (!$message) return null;

        $message->update($data);
        return $message;
    }

    public function markAsRead(int $id): bool
    {
        $message = $this->findById($id);
        if (! $message) return false;
        
        if ($message->status === 'new') {
            return $message->update(['is_read' => true, 'status' => 'read']);
        }
        return $message->update(['is_read' => true]);
    }

    public function delete(int $id): bool
    {
        $message = $this->findById($id);
        if (! $message) return false;

        return $message->delete();
    }

    public function bulkAction(array $ids, string $action, ?string $value = null): bool
    {
        if (empty($ids)) return false;

        switch ($action) {
            case 'delete':
                return ContactMessage::whereIn('id', $ids)->delete() > 0;
            case 'status':
                return ContactMessage::whereIn('id', $ids)->update(['status' => $value]) > 0;
            case 'read':
                return ContactMessage::whereIn('id', $ids)->update(['is_read' => true, 'status' => 'read']) > 0;
            case 'archive':
                return ContactMessage::whereIn('id', $ids)->update(['status' => 'archived']) > 0;
            default:
                return false;
        }
    }

    public function getUnreadCount(): int
    {
        return ContactMessage::where('status', 'new')->orWhere('is_read', false)->count();
    }

    public function getStatistics(): array
    {
        $total = ContactMessage::count();
        $new = ContactMessage::where('status', 'new')->count();
        $processing = ContactMessage::where('status', 'processing')->count();
        $replied = ContactMessage::where('status', 'replied')->count();
        $archived = ContactMessage::where('status', 'archived')->count();
        $spam = ContactMessage::where('status', 'spam')->count();

        $today = ContactMessage::whereDate('created_at', DB::raw('CURRENT_DATE'))->count();
        $thisWeek = ContactMessage::where('created_at', '>=', now()->startOfWeek())->count();
        $thisMonth = ContactMessage::where('created_at', '>=', now()->startOfMonth())->count();

        return [
            'total' => $total,
            'new' => $new,
            'processing' => $processing,
            'replied' => $replied,
            'archived' => $archived,
            'spam' => $spam,
            'today' => $today,
            'this_week' => $thisWeek,
            'this_month' => $thisMonth,
        ];
    }
}
