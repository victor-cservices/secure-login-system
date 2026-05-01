@extends('layouts.app')

@section('content')
    @php
        $props = [
            'csrf' => csrf_token(),
            'roles' => $roles->map(fn ($role) => [
                'id' => $role->id,
                'name' => $role->name,
                'slug' => $role->slug,
                'is_locked' => $role->slug === 'admin',
                'users_count' => $role->users->count(),
                'permissions' => $role->slug === 'admin'
                    ? collect($routes)->pluck('name')->values()
                    : $role->permissions->pluck('route_name')->values(),
                'update_url' => route('admin.roles.permissions.update', $role),
            ])->values(),
            'users' => $users->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'update_url' => route('admin.users.role.update', $user),
            ])->values(),
            'routes' => $routes,
            'storeUrl' => route('admin.roles.store'),
        ];
    @endphp

    <div
        data-vue-component="RoleAccessManager"
        data-props='@json($props)'
    ></div>
@endsection
