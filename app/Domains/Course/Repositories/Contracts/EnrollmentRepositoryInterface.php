<?php

namespace App\Domains\Course\Repositories\Contracts;

use App\Domains\Discussion\Models\Discussion;
use App\Domains\Discussion\Models\DiscussionReply;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DiscussionRepositoryInterface
{
    public function findById(int $id): ?Discussion;

    public function getByCourse(int $courseId, array $filters = []): LengthAwarePaginator;

    public function getByLesson(int $lessonId, array $filters = []): LengthAwarePaginator;

    public function getUserDiscussions(int $userId): LengthAwarePaginator;

    public function search(string $keyword, array $filters = []): LengthAwarePaginator;

    public function create(array $data): Discussion;

    public function update(Discussion $discussion, array $data): bool;

    public function delete(Discussion $discussion): bool;

    public function pin(Discussion $discussion): bool;

    public function unpin(Discussion $discussion): bool;

    public function lock(Discussion $discussion): bool;

    public function unlock(Discussion $discussion): bool;

    public function incrementViews(Discussion $discussion): void;

    public function addReply(Discussion $discussion, array $data): DiscussionReply;

    public function markAsSolution(DiscussionReply $reply): bool;

    public function getStats(int $courseId): array;
}
