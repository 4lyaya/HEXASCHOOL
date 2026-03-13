<?php

namespace App\Domains\Course\Events;

use App\Domains\Course\Models\Review;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CourseReviewed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Review $review
    ) {}
}
