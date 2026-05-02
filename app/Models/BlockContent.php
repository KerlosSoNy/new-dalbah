<?php

namespace App\Models;

use App\Jobs\BlockContentTransformationJob;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class BlockContent extends Model implements HasMedia
{
    //
    use SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'page_id',
        'section_id',
        'block_id',
        'language_id',
        'active',
        'details',
        'transformed_details',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'details' => 'array',
            'transformed_details' => 'array',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('block_contents')
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(368)
            ->height(232)
            ->performOnCollections('block_contents')
            ->queued();
    }

    public function mainImageUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $media = $this->getFirstMedia('block_contents');
            return $media ? $media->getUrl('thumb') : null;
        });
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'page_id', 'id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(PageSection::class, 'section_id', 'id');
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(SectionBlock::class, 'block_id', 'id');
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class, 'language_id', 'id');
    }

    /**
     * Scope a query to only include active details.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeHasActiveDetails($query) {}

    /**
     * Get formatted details in a structured and organized way.
     */
    public function getFormattedDetails(): array
    {
        $structuredData = [];

        Log::info($this->details);
        foreach ($this->details as $detail) {
            $formattedContents = [];

            foreach ($detail['contents'] as $content) {
                $key = $content['data']['key'] ?? 'unknown'; // Use 'unknown' if key is missing
                $formattedContents[$key] = $content['data'][$content['type']] ?? null;
            }

            $structuredData[] = $formattedContents;
        }

        return $structuredData;
    }
}
