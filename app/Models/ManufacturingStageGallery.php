<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManufacturingStageGallery extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'manufacturing_stage_id',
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
        'views_count' => 'integer',
        'sort_order' => 'integer',
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function manufacturingStage(): BelongsTo
    {
        return $this->belongsTo(ManufacturingStage::class, 'manufacturing_stage_id', 'id');
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(ManufacturingStageGalleryItem::class, 'manufacturing_stage_gallery_id', 'id');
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

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }
}
