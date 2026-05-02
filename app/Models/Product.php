<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    //
    protected $fillable = [
        'category_id',
        'slug',
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',

        'is_published',
        'is_featured',
        'published_at',
        'views_count',
        'sort_order',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductGalleryItem::class, 'product_id', 'id');
    }

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'en' ? $this->title_en : $this->title_ar;
    }

    public function getDescriptionAttribute(): string
    {
        return app()->getLocale() === 'en' ? $this->description_en : $this->description_ar;
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeSortOrder($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }
}
