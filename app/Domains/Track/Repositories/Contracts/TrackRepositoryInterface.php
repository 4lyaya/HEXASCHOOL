<?php

namespace App\Domains\Track\Repositories\Contracts;

use App\Domains\Track\Models\Track;
use Illuminate\Database\Eloquent\Collection;

interface TrackRepositoryInterface
{
    public function findById(int $id): ?Track;
    public function findBySlug(string $slug): ?Track;
    public function getAllActive(): Collection;
    public function getAllOrdered(): Collection;
}
