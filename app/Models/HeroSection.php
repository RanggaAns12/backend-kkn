<?php

namespace App\Models;


use App\Traits\HasTheme;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Fillable(['theme', 'headline', 'headline_highlight', 'sub_headline', 'description', 'button_text', 'button_link', 'button_secondary_text', 'button_secondary_link', 'features', 'image_path', 'video_path', 'is_active'])]
class HeroSection extends Model
{
    use HasTheme;
    use SoftDeletes;

    /**
     * Konversi tipe data kolom
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'features' => 'array',
        ];
    }

    /**
     * Relasi ke tabel users
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }
}
