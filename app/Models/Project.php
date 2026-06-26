<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

#[Fillable([
    'name',
    'slug',
    'category',
    'thumbnail',
    'location',
    'client',
    'date',
    'description',
    'before_image',
    'after_image',
    'is_featured',
    'status',
    'seo_title',
    'seo_description',
])]
class Project extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty();
    }

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'date' => 'date',
        ];
    }

    public function galleries()
    {
        return $this->hasMany(ProjectGallery::class)->orderBy('order');
    }
}
