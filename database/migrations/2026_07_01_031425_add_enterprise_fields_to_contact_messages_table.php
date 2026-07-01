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
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('category')->nullable()->after('subject');
            $table->string('status')->default('new')->after('is_read'); // new, read, processing, replied, closed, spam, archived
            $table->string('priority')->default('normal')->after('status'); // normal, medium, high, urgent
            $table->text('internal_notes')->nullable()->after('priority');
            $table->string('ip_address')->nullable()->after('internal_notes');
            $table->text('user_agent')->nullable()->after('ip_address');
            $table->string('referrer')->nullable()->after('user_agent');
            $table->string('landing_page')->nullable()->after('referrer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'status',
                'priority',
                'internal_notes',
                'ip_address',
                'user_agent',
                'referrer',
                'landing_page'
            ]);
        });
    }
};
