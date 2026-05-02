<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessSetting extends Model
{
    //

    protected $fillable = ['key_name', 'value', 'settings_type', 'setting_level_id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function level(): BelongsTo
    {
        return $this->belongsTo(SettingLevel::class, 'setting_level_id', 'id');
    }
}
