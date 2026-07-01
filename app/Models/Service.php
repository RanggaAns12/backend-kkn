<?php

namespace App\Models;


use App\Traits\HasTheme;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Fillable(['theme', 'title', 'slug', 'short_description', 'detailed_description', 'icon_or_image_path', 'image_path', 'icon_name', 'is_active'])]
class Service extends Model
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
        ];
    }

    /**
     * Relasi ke tabel users (siapa yang membuat layanan ini)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (Auth::check() && empty($model->created_by)) {
                $model->created_by = Auth::id();
            }
        });
    }
}
