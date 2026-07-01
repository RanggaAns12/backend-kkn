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
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->text('description')->nullable()->after('sub_headline');
            $table->string('button_text')->nullable()->after('description');
            $table->string('button_link')->nullable()->after('button_text');
            $table->string('button_secondary_text')->nullable()->after('button_link');
            $table->string('button_secondary_link')->nullable()->after('button_secondary_text');
            $table->json('features')->nullable()->after('button_secondary_link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->dropColumn([
                'description',
                'button_text',
                'button_link',
                'button_secondary_text',
                'button_secondary_link',
                'features'
            ]);
        });
    }
};
