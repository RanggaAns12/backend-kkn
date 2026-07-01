<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->text('summary')->nullable()->after('status');
            $table->string('cta_text')->nullable()->after('summary');
            $table->string('cta_link')->nullable()->after('cta_text');
            $table->integer('sort_order')->default(0)->after('cta_link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['summary', 'cta_text', 'cta_link', 'sort_order']);
        });
    }
};
