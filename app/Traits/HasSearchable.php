<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSearchable
{
    /**
     * Scope for searching
     */
    public function scopeSearch(Builder $query, ?string $keyword, array $fields = []): Builder
    {
        if (empty($keyword)) {
            return $query;
        }

        $searchFields = $fields ?: $this->searchableFields ?? [];

        if (empty($searchFields)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword, $searchFields) {
            foreach ($searchFields as $field) {
                $q->orWhere($field, 'LIKE', "%{$keyword}%");
            }
        });
    }

    /**
     * Scope for advanced search with relevance
     */
    public function scopeAdvancedSearch(Builder $query, ?string $keyword, array $options = []): Builder
    {
        if (empty($keyword)) {
            return $query;
        }

        $fields = $options['fields'] ?? $this->searchableFields ?? [];
        $weights = $options['weights'] ?? $this->searchableWeights ?? [];

        if (empty($fields)) {
            return $query;
        }

        $keywords = explode(' ', $keyword);
        $relevance = 0;

        foreach ($fields as $index => $field) {
            $weight = $weights[$field] ?? 1;

            foreach ($keywords as $word) {
                if (strlen($word) < 3) continue;

                $query->orWhere($field, 'LIKE', "%{$word}%");
                $relevance += $weight;
            }
        }

        // Add relevance as select if needed
        if ($relevance > 0 && !empty($options['with_relevance'])) {
            $query->selectRaw('*, ? as relevance', [$relevance]);
        }

        return $query;
    }

    /**
     * Scope for exact match
     */
    public function scopeExactMatch(Builder $query, string $field, $value): Builder
    {
        return $query->where($field, $value);
    }

    /**
     * Scope for where in
     */
    public function scopeWhereInArray(Builder $query, string $field, array $values): Builder
    {
        return $query->whereIn($field, $values);
    }

    /**
     * Scope for where between
     */
    public function scopeWhereBetween(Builder $query, string $field, $min, $max): Builder
    {
        return $query->whereBetween($field, [$min, $max]);
    }

    /**
     * Scope for where date
     */
    public function scopeWhereDate(Builder $query, string $field, string $date): Builder
    {
        return $query->whereDate($field, $date);
    }

    /**
     * Scope for where month
     */
    public function scopeWhereMonth(Builder $query, string $field, int $month): Builder
    {
        return $query->whereMonth($field, $month);
    }

    /**
     * Scope for where year
     */
    public function scopeWhereYear(Builder $query, string $field, int $year): Builder
    {
        return $query->whereYear($field, $year);
    }
}
