<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Cache;

trait ClearsHomepageCache
{
    protected static function bootClearsHomepageCache(): void
    {
        $flush = static function (): void {
            $keys = property_exists(static::class, 'cacheKeysToForget')
                ? static::$cacheKeysToForget
                : ['homepage_curated_data'];

            foreach ($keys as $key) {
                Cache::forget($key);
            }
        };

        static::saved($flush);
        static::deleted($flush);
    }
}
