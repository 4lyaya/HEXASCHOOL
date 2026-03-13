<?php

namespace App\Domains\User\Events;

use App\Domains\User\Models\User;
use App\Domains\Role\Models\Role;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserRoleChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public User $user,
        public Role $oldRole,
        public Role $newRole,
        public int $changedBy
    ) {}
}
