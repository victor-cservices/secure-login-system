@extends('layouts.app')

@section('content')
    @php
        $props = [
            'action' => route('tasks.update', $task),
            'method' => 'PUT',
            'submit' => 'Save changes',
            'csrf' => csrf_token(),
            'task' => [
                'title' => old('title', $task->title),
                'description' => old('description', $task->description),
                'user_id' => old('user_id', $task->user_id),
                'is_completed' => old('is_completed', $task->is_completed),
            ],
            'users' => $users->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ])->values(),
            'isAdmin' => auth()->user()->isAdmin(),
            'cancelUrl' => route('tasks.index'),
        ];
    @endphp

    <section class="panel">
        <div class="page-head">
            <div>
                <h1>Edit task</h1>
                <p class="muted">Only admins or the owner can modify this record.</p>
            </div>
        </div>

        <div
            data-vue-component="TaskForm"
            data-props='@json($props)'
        ></div>
    </section>
@endsection
