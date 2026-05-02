<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SectionBlock extends Model
{
    //
    protected $fillable = [
        'page_id',
        'section_id',
        'title',
        'key',
        'type', // Assuming type is a string that can be 'single' or 'multiple'
        'position',
        'is_active',
        'contents',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'contents' => 'array', // Assuming contents is stored as a JSON array
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'page_id', 'id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(PageSection::class, 'section_id', 'id');
    }

    public function contents(): HasMany
    {
        return $this->hasMany(BlockContent::class, 'block_id', 'id');
    }
}
