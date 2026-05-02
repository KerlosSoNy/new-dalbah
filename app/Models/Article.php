<?php

namespace App\Models;

use App\Jobs\ArticleContentTransformationJob;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Article extends Model implements HasMedia
{
    use InteractsWithMedia;

    //
    protected $fillable = [
        'title_en',
        'title_ar',
        'short_description_en',
        'short_description_ar',
        'author_en',
        'author_ar',
        'slug',
        'content',
        'category_id',
        'is_active',
        'views',
        'published_at',
    ];

    protected $casts = [
        'content' => 'array',
        'transformed_content' => 'array',
        'is_featured' => 'boolean',
        'is_popular' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('main_images')
            // ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp']);
    }

    // Conversions
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->performOnCollections('main_images')
            ->width(800)
            ->height(450)
            ->optimize()
            ->queued();
    }

    public function mainImageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('main_image');
            return $media ? $media->getUrl('thumb') : null;
        });
    }

    public function getMainImageAttribute(): ?string
    {
        return $this->getFirstMediaUrl('main_image', 'thumb');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Retrieve the content for a specific language from the content JSON column.
     *
     * @param string $language
     * @return array|null
     */
    public function getContentByLanguage(string $language): ?array
    {
        if (!is_array($this->transformed_content)) {
            return null;
        }

        // If content is an array of blocks/sections, each with a 'language' key
        foreach ($this->transformed_content as $item) {
            if (isset($item['language']) && $item['language'] === $language) {
                return $item;
            }
        }

        // If content is a single object with a 'language' key
        if (isset($this->transformed_content['language']) && $this->transformed_content['language'] === $language) {
            return $this->transformed_content;
        }

        return null;
    }

    /**
     * Generate the transformed content for the article
     * @return void
     */
    public function generateTransformedContent(): array
    {
        $transformedContent = [];

        foreach ($this->content as $item) {
            $newDetails = [];

            foreach ($item['content_details'] as $detail) {
                $value = null;

                if ($detail['type'] === 'text' && isset($detail['data']['text'])) {
                    $value = $detail['data']['text'];
                } elseif ($detail['type'] === 'list' && isset($detail['data']['items'])) {
                    $value = $detail['data']['items'];
                } else if ($detail['type'] === 'image' && isset($detail['data']['article_image'])) {
                    $value = Storage::url($detail['data']['article_image']);
                } else if ($detail['type'] === 'quote' && isset($detail['data']['quote'])) {
                    $value = $detail['data']['quote'];
                } else if ($detail['type'] === 'title' && isset($detail['data']['title'])) {
                    $value = $detail['data']['title'];
                }

                $newDetails[] = [
                    'value' => $value,
                    'type' => $detail['type']
                ];
            }

            $transformedContent[] = [
                'language' => $item['language'],
                'content_details' => $newDetails
            ];
        }
        return $transformedContent;
    }
}
