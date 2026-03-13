<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait HasCache
{
    protected static function getCacheKey($id, $suffix = ''): string
    {
        $model = strtolower(class_basename(static::class));
        $key = $model . '.' . $id;
        return $suffix ? $key . '.' . $suffix : $key;
    }

    protected static function getListCacheKey(array $params = []): string
    {
        $model = strtolower(class_basename(static::class));
        $key = $model . '.list';

        if (!empty($params)) {
            $key .= '.' . md5(json_encode($params));
        }

        return $key;
    }

    protected static function clearCache($id = null, array $tags = []): void
    {
        if ($id) {
            Cache::forget(static::getCacheKey($id));
        }

        // Clear list cache
        Cache::forget(static::getListCacheKey());

        // Clear tagged cache if supported
        if (!empty($tags) && method_exists(Cache::getStore(), 'tags')) {
            Cache::tags($tags)->flush();
        }
    }

    protected static function remember($key, $ttl, $callback, array $tags = [])
    {
        if (!empty($tags) && method_exists(Cache::getStore(), 'tags')) {
            return Cache::tags($tags)->remember($key, $ttl, $callback);
        }

        return Cache::remember($key, $ttl, $callback);
    }

    protected static function rememberForever($key, $callback, array $tags = [])
    {
        if (!empty($tags) && method_exists(Cache::getStore(), 'tags')) {
            return Cache::tags($tags)->rememberForever($key, $callback);
        }

        return Cache::rememberForever($key, $callback);
    }

    public static function bootHasCache()
    {
        static::created(function ($model) {
            $model->clearCache();
        });

        static::updated(function ($model) {
            $model->clearCache();
        });

        static::deleted(function ($model) {
            $model->clearCache();
        });
    }
}
