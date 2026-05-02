<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManufacturingStage extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    // Route Key Name
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(ManufacturingStageGallery::class, 'manufacturing_stage_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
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
}
