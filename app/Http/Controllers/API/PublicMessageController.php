<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePublicMessageRequest;
use App\Repositories\Contracts\ContactMessageRepositoryInterface;
use Illuminate\Http\JsonResponse;

class PublicMessageController extends Controller
{
    public function __construct(
        private ContactMessageRepositoryInterface $messageRepo
    ) {}

    /**
     * Menerima kiriman pesan dari pengunjung website dengan sanitasi Anti-XSS.
     */
    public function store(StorePublicMessageRequest $request): JsonResponse
    {
        // Validasi dan Sanitasi XSS sudah ditangani sepenuhnya oleh StorePublicMessageRequest
        $this->messageRepo->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Pesan Anda berhasil dikirim. Tim kami akan segera menghubungi Anda kembali.',
        ], 201);
    }
}
