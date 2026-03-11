<?php

namespace App\Domains\Track\Repositories;

use App\Domains\Track\Models\Track;
use App\Domains\Track\Repositories\Contracts\TrackRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TrackRepository implements TrackRepositoryInterface
{
    public function findById(int $id): ?Track
    {
        return Track::find($id);
    }

    public function findBySlug(string $slug): ?Track
    {
        return Track::where('slug', $slug)->first();
    }

    public function getAllActive(): Collection
    {
        return Track::active()->ordered()->get();
    }

    public function getAllOrdered(): Collection
    {
        return Track::ordered()->get();
    }
}
