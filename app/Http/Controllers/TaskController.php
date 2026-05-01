<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpsertTaskRequest;
use App\Models\Task;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(
        private readonly TaskRepository $tasks,
        private readonly TaskService $taskService,
        private readonly UserRepository $users,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Task::class);

        $tasks = $this->tasks->paginateVisibleFor($request->user());

        return view('tasks.index', compact('tasks'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Task::class);

        return view('tasks.create', [
            'task' => new Task,
            'users' => $this->assignableUsers($request),
        ]);
    }

    public function store(UpsertTaskRequest $request): RedirectResponse
    {
        Gate::authorize('create', Task::class);

        $this->taskService->createTask($request->toDto(), $request->user());

        return redirect()->route('tasks.index')->with('status', 'Task created.');
    }

    public function edit(Request $request, Task $task): View
    {
        Gate::authorize('update', $task);

        return view('tasks.edit', [
            'task' => $task,
            'users' => $this->assignableUsers($request),
        ]);
    }

    public function update(UpsertTaskRequest $request, Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $this->taskService->updateTask($task, $request->toDto(), $request->user());

        return redirect()->route('tasks.index')->with('status', 'Task updated.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $this->taskService->deleteTask($task, $request->user());

        return redirect()->route('tasks.index')->with('status', 'Task deleted.');
    }

    private function assignableUsers(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            return collect([$request->user()]);
        }

        return $this->users->allOrderedByName();
    }
}
