<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait HasCache
{
    protected static function getCacheKey($id, $suffix = '')
    {
        $model = class_basename(static::class);
        $key = strtolower($model) . '.' . $id;
        return $suffix ? $key . '.' . $suffix : $key;
    }

    protected static function clearCache($id = null)
    {
        if ($id) {
            Cache::forget(static::getCacheKey($id));
        }

        // Clear list cache
        Cache::forget(strtolower(class_basename(static::class)) . '.list');
    }

    protected static function remember($key, $ttl, $callback)
    {
        return Cache::remember($key, $ttl, $callback);
    }
}
