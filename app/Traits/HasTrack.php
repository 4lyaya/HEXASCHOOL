<?php

namespace App\Traits;

use App\Domains\Track\Models\Track;

trait HasTrack
{
    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    public function hasTrack(): bool
    {
        return !is_null($this->track_id);
    }

    public function getTrackName(): ?string
    {
        return $this->track?->name;
    }

    public function isWebDeveloper(): bool
    {
        return $this->track?->slug === 'web-developer';
    }

    public function isMobileDeveloper(): bool
    {
        return $this->track?->slug === 'mobile-developer';
    }

    public function isGameDeveloper(): bool
    {
        return $this->track?->slug === 'game-developer';
    }
}
