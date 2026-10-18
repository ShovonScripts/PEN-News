<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    /**
     * In-request copy of all settings so repeated get() calls never re-hit
     * the DB or the cache backend.
     *
     * @var array<string, string|null>|null
     */
    private static ?array $loaded = null;

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::allCached();

        return array_key_exists($key, $settings) ? $settings[$key] : $default;
    }

    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        static::flushCache();
    }

    public static function flushCache(): void
    {
        static::$loaded = null;
        Cache::forget('settings.all');
    }

    /**
     * @return array<string, string|null>
     */
    private static function allCached(): array
    {
        if (static::$loaded !== null) {
            return static::$loaded;
        }

        return static::$loaded = Cache::remember(
            'settings.all',
            3600,
            fn () => static::query()->pluck('value', 'key')->all()
        );
    }
}
