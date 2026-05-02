<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class NewsSliderContent extends Model
{
    //
    protected $fillable = [
        'title_en',
        'title_ar',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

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
}
