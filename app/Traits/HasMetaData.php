<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasMetaData
{
    /**
     * Get metadata attribute
     */
    protected function metadata(): Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true) ?? [],
            set: fn($value) => is_array($value) ? json_encode($value) : $value,
        );
    }

    /**
     * Get a specific meta value
     */
    public function getMeta(string $key, $default = null)
    {
        $metadata = $this->metadata ?? [];

        return data_get($metadata, $key, $default);
    }

    /**
     * Set a specific meta value
     */
    public function setMeta(string $key, $value): void
    {
        $metadata = $this->metadata ?? [];
        data_set($metadata, $key, $value);

        $this->metadata = $metadata;
    }

    /**
     * Update multiple meta values
     */
    public function updateMeta(array $values): void
    {
        $metadata = array_merge($this->metadata ?? [], $values);
        $this->metadata = $metadata;
    }

    /**
     * Remove a specific meta key
     */
    public function removeMeta(string $key): void
    {
        $metadata = $this->metadata ?? [];
        data_forget($metadata, $key);

        $this->metadata = $metadata;
    }

    /**
     * Check if meta key exists
     */
    public function hasMeta(string $key): bool
    {
        return data_get($this->metadata ?? [], $key) !== null;
    }

    /**
     * Increment a numeric meta value
     */
    public function incrementMeta(string $key, int $amount = 1): int
    {
        $current = (int) $this->getMeta($key, 0);
        $newValue = $current + $amount;

        $this->setMeta($key, $newValue);

        return $newValue;
    }

    /**
     * Decrement a numeric meta value
     */
    public function decrementMeta(string $key, int $amount = 1): int
    {
        $current = (int) $this->getMeta($key, 0);
        $newValue = max(0, $current - $amount);

        $this->setMeta($key, $newValue);

        return $newValue;
    }

    /**
     * Push value to meta array
     */
    public function pushMeta(string $key, $value): array
    {
        $array = $this->getMeta($key, []);

        if (!is_array($array)) {
            $array = [$array];
        }

        $array[] = $value;
        $this->setMeta($key, $array);

        return $array;
    }

    /**
     * Pull value from meta array
     */
    public function pullMeta(string $key, $value): array
    {
        $array = $this->getMeta($key, []);

        if (!is_array($array)) {
            return $array;
        }

        $array = array_values(array_filter($array, fn($item) => $item != $value));
        $this->setMeta($key, $array);

        return $array;
    }
}
