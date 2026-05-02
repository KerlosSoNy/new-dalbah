<?php

namespace App\Services;

use App\Models\BusinessSetting;
use App\Models\SettingLevel;

class SettingLevelService
{
    /**
     * Get the value of a setting key from the latest setting level by version.
     *
     * @param string $keyName
     * @param string|null $level
     * @param mixed $default
     * @return mixed
     */
    public function getLatestSettingValue(string $keyName, $default = null)
    {
        $query = SettingLevel::query()
            // ->when($level, fn($q) => $q->where('level', $level))
            ->orderByRaw('version DESC, created_at DESC');

        $latestLevel = $query->first();

        if (!$latestLevel) {
            return $default; // No setting levels found
        }

        $setting = BusinessSetting::query()
            ->where('setting_level_id', $latestLevel->id)
            ->where('key_name', $keyName)
            ->first(['key_name', 'value']);

        return $setting ? $setting->value : $default;
    }

    public function getLatestSettings()
    {
        $query = SettingLevel::query()
            // ->when($level, fn($q) => $q->where('level', $level))
            ->orderByRaw('version DESC, created_at DESC');

        $latestLevel = $query->first();

        if (!$latestLevel) {
            return []; // No setting levels found
        }

        $settings = BusinessSetting::query()
            ->where('setting_level_id', $latestLevel->id)
            ->whereIn('key_name', [
                'business_name_en',
                'business_name_ar',
                'business_address_en',
                'business_address_ar',
                'work_field_en',
                'work_field_ar',
                'business_contact_number',
                'business_contact_email',
                'facebook_url',
                'twitter_url',
                'instagram_url',
                'linkedin_url',
                'youtube_url',
                'tiktok_url',
                'trade_licence_number',
                'latitude',
                'longitude',
            ])
            ->get(['key_name', 'value']);

        return $settings;
    }
}
