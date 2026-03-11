<?php

namespace App\Traits;

trait HasSortable
{
    protected static function bootHasSortable()
    {
        static::creating(function ($model) {
            if (empty($model->sort_order)) {
                $model->sort_order = static::getNextSortOrder($model);
            }
        });
    }

    protected static function getNextSortOrder($model)
    {
        return static::where($model->getSortableGroupBy())
            ->max('sort_order') + 1;
    }

    protected function getSortableGroupBy()
    {
        if (property_exists($this, 'sortableGroupBy')) {
            return $this->sortableGroupBy;
        }
        return [];
    }

    public function moveUp()
    {
        $previous = static::where($this->getSortableGroupBy())
            ->where('sort_order', '<', $this->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previous) {
            $temp = $this->sort_order;
            $this->sort_order = $previous->sort_order;
            $previous->sort_order = $temp;

            $this->save();
            $previous->save();
        }

        return $this;
    }

    public function moveDown()
    {
        $next = static::where($this->getSortableGroupBy())
            ->where('sort_order', '>', $this->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($next) {
            $temp = $this->sort_order;
            $this->sort_order = $next->sort_order;
            $next->sort_order = $temp;

            $this->save();
            $next->save();
        }

        return $this;
    }
}
