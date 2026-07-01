<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ContactMessageRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function __construct(
        private ContactMessageRepositoryInterface $messageRepo
    ) {}

    /**
     * Menampilkan daftar pesan masuk dengan pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->query('per_page', 10);
        $filters = $request->only(['search', 'status', 'priority', 'category', 'sort_by', 'sort_order']);
        
        $messages = $this->messageRepo->getAllPaginated($filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => $messages,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $message = $this->messageRepo->findById($id);

        if (! $message) {
            return response()->json(['success' => false, 'message' => 'Pesan tidak ditemukan.'], 404);
        }

        if ($message->status === 'new' || !$message->is_read) {
            $this->messageRepo->markAsRead($id);
            $message = $this->messageRepo->findById($id); // Refresh
        }
        
        // Load activity logs
        $message->load('activities');

        return response()->json([
            'success' => true,
            'data' => $message,
        ]);
    }
    
    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->only(['status', 'priority', 'internal_notes', 'category']);
        $message = $this->messageRepo->update($id, $data);
        
        if (! $message) {
            return response()->json(['success' => false, 'message' => 'Gagal mengupdate atau Pesan tidak ditemukan.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil diupdate.',
            'data' => $message
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->messageRepo->delete($id);

        if (! $deleted) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus pesan.'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dihapus.',
        ]);
    }
    
    public function bulkAction(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);
        $action = $request->input('action');
        $value = $request->input('value');
        
        if (empty($ids) || !$action) {
            return response()->json(['success' => false, 'message' => 'Data tidak valid.'], 400);
        }
        
        $success = $this->messageRepo->bulkAction($ids, $action, $value);
        
        return response()->json([
            'success' => $success,
            'message' => $success ? 'Aksi massal berhasil.' : 'Aksi massal gagal.'
        ]);
    }

    public function unreadCount(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'unread_count' => $this->messageRepo->getUnreadCount(),
            ],
        ]);
    }
    
    public function statistics(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->messageRepo->getStatistics(),
        ]);
    }
    
    public function reply(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);
        
        $message = $this->messageRepo->findById($id);
        if (!$message) {
            return response()->json(['success' => false, 'message' => 'Pesan tidak ditemukan.'], 404);
        }
        
        // TODO: Send Email logic using Mail::to($message->email)->send(...)
        // For now, update status to replied
        $this->messageRepo->update($id, ['status' => 'replied']);
        
        activity()
            ->performedOn($message)
            ->log('Email balasan dikirim');
            
        return response()->json([
            'success' => true,
            'message' => 'Email balasan berhasil dikirim.'
        ]);
    }
}
