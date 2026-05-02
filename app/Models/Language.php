<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Language extends Model
{
    //
    protected $casts = [
        'is_rtl' => 'boolean',
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Scope a query to only include active languages.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to order languages by display order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order');
    }

    /**
     * Get formatted locale for app configuration.
     */
    public function getFormattedLocaleAttribute()
    {
        return str_replace('_', '-', $this->locale);
    }

    public function blockContents(): HasMany
    {
        return $this->hasMany(BlockContent::class, 'language_id', 'id');
    }
}
