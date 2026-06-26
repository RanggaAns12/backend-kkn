<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Fillable(['website_name', 'logo_path', 'footer_text'])]
class Setting extends Model
{
    use SoftDeletes;

    /**
     * Relasi ke tabel users untuk mengetahui siapa yang terakhir mengubah data.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Booted method untuk keamanan:
     * Otomatis mengisi updated_by dari sesi admin yang sedang login
     */
    protected static function booted(): void
    {
        static::saving(function (self $model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }
}
