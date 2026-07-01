<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $heroes = DB::table('hero_sections')->get();

        foreach ($heroes as $hero) {
            $headline = $hero->headline;
            
            // Check if there is a span tag to extract the highlight word
            if (preg_match('/<span[^>]*>(.*?)<\/span>/i', $headline, $matches)) {
                $highlightText = strip_tags($matches[1]);
                $cleanHeadline = strip_tags($headline);
                // Also decode HTML entities if any
                $cleanHeadline = html_entity_decode($cleanHeadline, ENT_QUOTES);
                $highlightText = html_entity_decode($highlightText, ENT_QUOTES);

                DB::table('hero_sections')
                    ->where('id', $hero->id)
                    ->update([
                        'headline' => $cleanHeadline,
                        'headline_highlight' => $highlightText,
                    ]);
            } else {
                $cleanHeadline = strip_tags($headline);
                $cleanHeadline = html_entity_decode($cleanHeadline, ENT_QUOTES);
                
                DB::table('hero_sections')
                    ->where('id', $hero->id)
                    ->update([
                        'headline' => $cleanHeadline,
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hero_sections', function (Blueprint $table) {
            //
        });
    }
};
