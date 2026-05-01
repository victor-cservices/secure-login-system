@extends('layouts.app')

@section('content')
    @php
        $props = [
            'users' => $users->getCollection()->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => ucfirst($user->role),
                'tasks_count' => $user->tasks_count,
                'created_at' => $user->created_at->format('M d, Y'),
            ])->values(),
            'links' => $users->linkCollection(),
        ];
    @endphp

    <div
        data-vue-component="AdminUsers"
        data-props='@json($props)'
    ></div>
@endsection
