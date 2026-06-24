<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique(); // Untuk URL SEO Friendly
            $table->text('short_description'); // Untuk Beranda
            $table->longText('detailed_description'); // Untuk halaman detail layanan
            $table->string('icon_or_image_path')->nullable();
            $table->boolean('is_active')->default(true)->index(); // Diambil oleh Nuxt, butuh Index
            
            // Relasi ke tabel users (Siapa admin yang membuat layanan ini)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
