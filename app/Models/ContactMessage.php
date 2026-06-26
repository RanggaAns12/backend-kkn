<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'email', 'subject', 'message', 'is_read'])]
class ContactMessage extends Model
{
    use SoftDeletes;

    /**
     * Konversi tipe data kolom
     */
    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }
}
