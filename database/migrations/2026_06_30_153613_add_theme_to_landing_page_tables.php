<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Daftar tabel yang membutuhkan mode dual theme (Fabrikasi & Renovasi)
     */
    private array $tables = [
        'hero_sections',
        'about_sections',
        'services',
        'projects',
        'why_choose_uss',
        'company_statistics',
        'processs',
        'clients',
        'testimonials',
        'timelines',
        'faqs',
        'company_stories',
        'visions',
        'missions',
        'core_values',
        'company_galleries',
        'feature_lists',
        'articles',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $tableBlueprint) use ($table) {
                    if (!Schema::hasColumn($table, 'theme')) {
                        $tableBlueprint->string('theme', 50)->default('fabrikasi')->index()->after('id')->comment('Tema / Mode konten (fabrikasi, renovasi)');
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_page_tables', function (Blueprint $table) {
            //
        });
    }
};
