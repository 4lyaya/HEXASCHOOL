<?php

namespace App\Domains\Course\Events;

use App\Domains\Course\Models\LessonProgress;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LessonCompleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public LessonProgress $progress
    ) {}
}
