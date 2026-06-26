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
        $messages = $this->messageRepo->getAllPaginated($perPage);

        return response()->json([
            'success' => true,
            'data' => $messages,
        ]);
    }

    /**
     * Menampilkan detail pesan dan otomatis menandainya sebagai "sudah dibaca".
     */
    public function show(int $id): JsonResponse
    {
        $message = $this->messageRepo->findById($id);

        if (! $message) {
            return response()->json(['success' => false, 'message' => 'Pesan tidak ditemukan.'], 404);
        }

        // Jika pesan belum dibaca, langsung tandai sebagai sudah dibaca
        if (! $message->is_read) {
            $this->messageRepo->markAsRead($id);
        }

        return response()->json([
            'success' => true,
            'data' => $message,
        ]);
    }

    /**
     * Menghapus pesan masuk.
     */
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

    /**
     * Menampilkan jumlah pesan yang belum dibaca (Berguna untuk notifikasi/badge merah di Admin Panel).
     */
    public function unreadCount(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'unread_count' => $this->messageRepo->getUnreadCount(),
            ],
        ]);
    }
}
