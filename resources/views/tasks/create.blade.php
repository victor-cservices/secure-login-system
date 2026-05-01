@extends('layouts.app')

@section('content')
    @php
        $props = [
            'action' => route('tasks.store'),
            'method' => 'POST',
            'submit' => 'Create task',
            'csrf' => csrf_token(),
            'task' => [
                'title' => old('title', ''),
                'description' => old('description', ''),
                'user_id' => old('user_id', auth()->id()),
                'is_completed' => old('is_completed', false),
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
                <h1>New task</h1>
                <p class="muted">Tasks are stored with an owner for access control.</p>
            </div>
        </div>

        <div
            data-vue-component="TaskForm"
            data-props='@json($props)'
        ></div>
    </section>
@endsection
