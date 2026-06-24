<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Repositories\Contracts\ContactRepositoryInterface;

class ContactController extends Controller
{
    public function __construct(
        private ContactRepositoryInterface $contactRepo
    ) {}

    /**
     * Menampilkan data Informasi Kontak ke Admin Panel.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->contactRepo->getContact()
        ]);
    }

    /**
     * Menyimpan atau memperbarui data Informasi Kontak.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'google_maps_link' => ['nullable', 'url'], // Validasi memastikan ini adalah URL yang valid
        ]);

        $validated['updated_by'] = $request->user()->id;

        $contact = $this->contactRepo->updateOrCreate($validated);

        return response()->json([
            'success' => true,
            'message' => 'Informasi Kontak berhasil disimpan.',
            'data' => $contact
        ]);
    }
}