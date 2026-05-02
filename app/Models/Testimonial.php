<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Testimonial extends Model implements HasMedia
{
    use InteractsWithMedia;
    //
    protected $fillable = [
        'name_en',
        'name_ar',
        'content_en',
        'content_ar',
        'rating',
        'position',
        'job_title',
        'active',
        'service_id',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('testimonial-images')
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(368)
            ->height(232)
            ->optimize()
            ->queued();
    }

    public function mainImageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('testimonial-images');
            return $media ? $media->getUrl('thumb') : null;
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(OurService::class, 'service_id', 'id');
    }
}
