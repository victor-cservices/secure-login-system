<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\TaskRepository;
use Illuminate\Http\JsonResponse;

class TaskApiController extends Controller
{
    public function __construct(
        private readonly TaskRepository $tasks,
    ) {}

    public function index(): JsonResponse
    {
        $tasks = $this->tasks->allCreatedWithUsers()
            ->map(fn ($task): array => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'is_completed' => $task->is_completed,
                'created_at' => $task->created_at?->toJSON(),
                'updated_at' => $task->updated_at?->toJSON(),
                'user' => [
                    'id' => $task->user?->id,
                    'name' => $task->user?->name,
                ],
            ]);

        return response()->json([
            'data' => $tasks,
        ]);
    }
}
