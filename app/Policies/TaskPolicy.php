<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->hasCurrentRouteAccess($user)
            ? Response::allow()
            : Response::deny('Your role cannot view tasks.');
    }

    public function create(User $user): Response
    {
        return $this->hasCurrentRouteAccess($user)
            ? Response::allow()
            : Response::deny('Your role cannot create tasks.');
    }

    public function update(User $user, Task $task): Response
    {
        if (! $this->ownsTaskOrIsAdmin($user, $task)) {
            return Response::deny('You can only update your own tasks.');
        }

        return $this->hasCurrentRouteAccess($user)
            ? Response::allow()
            : Response::deny('Your role cannot update tasks.');
    }

    public function delete(User $user, Task $task): Response
    {
        if (! $this->ownsTaskOrIsAdmin($user, $task)) {
            return Response::deny('You can only delete your own tasks.');
        }

        return $this->hasCurrentRouteAccess($user)
            ? Response::allow()
            : Response::deny('Your role cannot delete tasks.');
    }

    private function ownsTaskOrIsAdmin(User $user, Task $task): bool
    {
        return $user->isAdmin() || $task->user_id === $user->id;
    }

    private function hasCurrentRouteAccess(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $role = $user->roleDefinition()->with('permissions')->first();

        return (bool) $role?->hasRouteAccess(request()->route()?->getName());
    }
}
