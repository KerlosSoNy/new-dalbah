<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class OurService extends Model implements HasMedia
{
    use InteractsWithMedia;
    //
    protected $casts = [
        'stages' => 'array',
        'steps' => 'array',
        'features' => 'array',
        'target_audience' => 'array',
        'why_choose_us' => 'array',
    ];

    protected $fillable = [
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'stages',
        'steps',
        'features',
        'target_audience',
        'why_choose_us',
        'active',
        'slug',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('first_image')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])
            ->singleFile();

        $this->addMediaCollection('second_image')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])
            ->singleFile();
    }

    public function firstImageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('first_image');
            return $media ? $media->getUrl('') : null;
        });
    }

    public function secondImageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('second_image');
            return $media ? $media->getUrl('') : null;
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class, 'service_id', 'id');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class, 'service_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
