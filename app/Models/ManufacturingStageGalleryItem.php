<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ManufacturingStageGalleryItem extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'manufacturing_stage_id',
        'manufacturing_stage_gallery_id',
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'sort_order',
        'views_count',
        'is_published',
        'is_featured',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
        'views_count' => 'integer',
        'published_at' => 'datetime',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery_images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->performOnCollections('gallery_images')
            ->width(800)
            ->height(450)
            ->optimize()
            ->queued();
    }

    public function thumbnailImageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('gallery_images');
            return $media ? $media->getUrl('thumb') : null;
        });
    }

    public function imageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('gallery_images');
            return $media ? $media->getUrl('') : null;
        });
    }

    public function manufacturingStage(): BelongsTo
    {
        return $this->belongsTo(ManufacturingStage::class, 'manufacturing_stage_id', 'id');
    }

    public function manufacturingStageGallery(): BelongsTo
    {
        return $this->belongsTo(ManufacturingStageGallery::class, 'manufacturing_stage_gallery_id', 'id');
    }

    public function title(): Attribute
    {
        return Attribute::make(get: function () {
            return session('lang') === 'en' ? $this->title_en : $this->title_ar;
        });
    }

    public function description(): Attribute
    {
        return Attribute::make(get: function () {
            return session('lang') === 'en' ? $this->description_en : $this->description_ar;
        });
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
