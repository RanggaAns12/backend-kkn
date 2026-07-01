<?php

namespace App\Models;


use App\Traits\HasTheme;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

#[Fillable(['theme', 
    'title',
    'description',
    'icon',
    'order',
    'status',
])]
class WhyChooseUs extends Model
{
    use HasTheme;
    use HasFactory, LogsActivity, SoftDeletes;

    protected $table = 'why_choose_uses';

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty();
    }
}
