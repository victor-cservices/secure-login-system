@extends('layouts.app')

@section('content')
    @php
        $props = [
            'tasks' => $tasks->getCollection()->map(fn ($task) => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'owner' => $task->user->name,
                'is_completed' => $task->is_completed,
                'updated_at' => $task->updated_at->format('M d, Y'),
                'edit_url' => route('tasks.edit', $task),
                'delete_url' => route('tasks.destroy', $task),
            ])->values(),
            'links' => $tasks->linkCollection(),
            'isAdmin' => auth()->user()->isAdmin(),
            'createUrl' => route('tasks.create'),
            'csrf' => csrf_token(),
        ];
    @endphp

    <div
        data-vue-component="TaskIndex"
        data-props='@json($props)'
    ></div>
@endsection
