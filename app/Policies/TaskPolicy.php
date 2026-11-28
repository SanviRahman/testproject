<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    // Check task ownership before updating
    public function update(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    // Check task ownership before deleting
    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }
}
