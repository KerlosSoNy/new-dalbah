<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class TeamMember extends Model implements HasMedia
{

    use InteractsWithMedia;

    protected $fillable = [
        'name_en',
        'name_ar',
        'email',
        'phone',
        'position',
        'department',
        'experience_level',
        'bio',
        'skills',
        'linkedin_url',
        'twitter_url',
        'website_url',
        'profile_image',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('team_members')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp']);
    }

    public function profileImageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('team_members');
            return $media ? $media->getUrl('') : null;
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getExperienceLevelLabelAttribute(): string
    {
        return match ($this->experience_level) {
            'entry' => 'Entry Level (0-2 years)',
            'mid' => 'Mid Level (3-5 years)',
            'senior' => 'Senior Level (6-10 years)',
            'lead' => 'Lead/Principal (10+ years)',
            default => 'Not specified',
        };
    }
}
