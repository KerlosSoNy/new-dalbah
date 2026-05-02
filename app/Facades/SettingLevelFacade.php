<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string getLatestSettingValue(string $keyName, $default = null)
 * @method static array getLatestSettings()
 */
class SettingLevelFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'settingLevelService';
    }
}
