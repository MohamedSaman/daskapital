<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, string $default = ''): string
    {
        $settings = Cache::remember('dk_site_settings', 3600, function () {
            return self::query()->pluck('value', 'key')->all();
        });

        return (string) ($settings[$key] ?? $default);
    }

    public static function clearCache(): void
    {
        Cache::forget('dk_site_settings');
        Cache::forget('dk_services');
        Cache::forget('dk_sectors');
    }
}
