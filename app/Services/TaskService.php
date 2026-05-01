<?php

namespace App\Services;

use App\Data\TaskData;
use App\Models\Task;
use App\Models\User;
use App\Repositories\TaskRepository;
use Symfony\Component\HttpFoundation\Response;

class TaskService
{
    public function __construct(
        private readonly TaskRepository $tasks,
    ) {}

    public function createTask(TaskData $data, User $actor): Task
    {
        return $this->tasks->create($data->toPersistenceArray($this->ownerId($actor, $data->userId)));
    }

    public function updateTask(Task $task, TaskData $data, User $actor): bool
    {
        $this->authorizeTaskAccess($actor, $task);

        return $this->tasks->update($task, $data->toPersistenceArray($this->ownerId($actor, $data->userId)));
    }

    public function deleteTask(Task $task, User $actor): ?bool
    {
        $this->authorizeTaskAccess($actor, $task);

        return $this->tasks->delete($task);
    }

    public function authorizeTaskAccess(User $actor, Task $task): void
    {
        if (! $actor->isAdmin() && $task->user_id !== $actor->id) {
            abort(Response::HTTP_FORBIDDEN);
        }
    }

    private function ownerId(User $actor, ?int $validatedUserId): int
    {
        return $actor->isAdmin()
            ? (int) $validatedUserId
            : (int) $actor->id;
    }
}
