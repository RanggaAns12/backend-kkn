<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeroSectionRequest;
use App\Models\HeroSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeroSectionController extends Controller
{
    /**
     * Menyimpan atau memperbarui Hero Section beserta file (Gambar & Video)
     */
    public function storeOrUpdate(HeroSectionRequest $request, ?HeroSection $heroSection = null): JsonResponse
    {
        $validated = $request->validated();

        // 1. Logika Penyimpanan Video yang Aman
        if ($request->hasFile('video_path')) {
            // Hapus video lama jika ada agar tidak menumpuk di storage (Storage Optimization)
            if ($heroSection && $heroSection->video_path) {
                Storage::disk('public')->delete($heroSection->video_path);
            }

            $file = $request->file('video_path');

            // Generate nama file acak yang SANGAT UNIK & AMAN (mencegah bentrokan dan serangan path traversal)
            $filename = Str::uuid().'.'.$file->getClientOriginalExtension();

            // Simpan ke disk (local public atau s3)
            $path = $file->storeAs('hero-videos', $filename, 'public');
            $validated['video_path'] = $path;
        }

        // Logika Penyimpanan Gambar
        if ($request->hasFile('image_path')) {
            if ($heroSection && $heroSection->image_path) {
                Storage::disk('public')->delete($heroSection->image_path);
            }
            $file = $request->file('image_path');
            $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('hero-images', $filename, 'public');
            $validated['image_path'] = $path;
        }

        // Simpan Data ke Database
        $hero = HeroSection::updateOrCreate(
            ['id' => $heroSection?->id],
            $validated
        );

        // 2. Membentuk Response dengan Absolute URL yang mendukung lokal maupun Cloud S3
        return response()->json([
            'success' => true,
            'message' => 'Hero Section berhasil disimpan.',
            'data' => [
                'id' => $hero->id,
                'headline' => $hero->headline,
                'sub_headline' => $hero->sub_headline,
                'description' => $hero->description,
                'button_text' => $hero->button_text,
                'button_link' => $hero->button_link,
                'button_secondary_text' => $hero->button_secondary_text,
                'button_secondary_link' => $hero->button_secondary_link,
                'features' => $hero->features,
                // Menggunakan Storage::url() memastikan kompatibilitas baik itu S3 atau lokal
                'image_url' => $hero->image_path ? Storage::url($hero->image_path) : null,
                'video_url' => $hero->video_path ? Storage::url($hero->video_path) : null,
                'is_active' => $hero->is_active,
            ],
        ], 200);
    }
}
