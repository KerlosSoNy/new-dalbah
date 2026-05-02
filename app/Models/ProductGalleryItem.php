<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ProductGalleryItem extends Model implements HasMedia
{
    //
    use InteractsWithMedia;

    protected $fillable = [
        'product_id',
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'is_published',
        'is_featured',
        'published_at',
        'sort_order',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('product_images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->performOnCollections('product_images')
            ->width(800)
            ->height(450)
            ->optimize()
            ->queued();
    }

    public function thumbnailImageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('product_images');
            return $media ? $media->getUrl('') : null;
        });
    }

    public function imageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('product_images');
            return $media ? $media->getUrl('') : null;
        });
    }

    public function protected(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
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
