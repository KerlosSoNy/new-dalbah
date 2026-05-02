<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SettingLevel extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'description',
        'level',
        'version',
    ];

    public function settings(): HasMany
    {
        return $this->hasMany(BusinessSetting::class, 'setting_level_id', 'id');
    }
}
