<?php

namespace App\Repositories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository
{
    public function paginateVisibleFor(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return Task::query()
            ->with('user')
            ->when(! $user->isAdmin(), fn ($query) => $query->whereBelongsTo($user))
            ->latest()
            ->paginate($perPage);
    }

    public function latestVisibleFor(User $user, int $limit = 6): Collection
    {
        return Task::query()
            ->with('user')
            ->when(! $user->isAdmin(), fn ($query) => $query->whereBelongsTo($user))
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function allCreatedWithUsers(): Collection
    {
        return Task::query()
            ->with('user')
            ->orderByDesc('id')
            ->get();
    }

    public function visibleCountFor(User $user): int
    {
        return Task::query()
            ->when(! $user->isAdmin(), fn ($query) => $query->whereBelongsTo($user))
            ->count();
    }

    /**
     * @param  array{title: string, description: string|null, is_completed: bool, user_id: int}  $attributes
     */
    public function create(array $attributes): Task
    {
        return Task::create($attributes);
    }

    /**
     * @param  array{title: string, description: string|null, is_completed: bool, user_id: int}  $attributes
     */
    public function update(Task $task, array $attributes): bool
    {
        return $task->update($attributes);
    }

    public function delete(Task $task): ?bool
    {
        return $task->delete();
    }
}
