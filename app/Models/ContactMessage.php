<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

#[Fillable([
    'name', 'email', 'phone', 'company', 'service_type', 'category', 'subject', 
    'message', 'attachment_path', 'is_read', 'status', 'priority', 'internal_notes',
    'ip_address', 'user_agent', 'referrer', 'landing_page'
])]
class ContactMessage extends Model
{
    use SoftDeletes, LogsActivity;

    /**
     * Konversi tipe data kolom
     */
    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
