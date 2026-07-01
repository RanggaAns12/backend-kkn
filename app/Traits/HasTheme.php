<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasTheme
{
    /**
     * Scope a query to only include records of a given theme.
     */
    public function scopeOfTheme(Builder $query, ?string $theme): Builder
    {
        if ($theme) {
            return $query->where('theme', $theme);
        }
        return $query;
    }
}
