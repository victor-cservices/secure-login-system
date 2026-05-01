<?php

namespace App\Repositories;

use App\Data\RegisterData;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UserRepository
{
    public function createRegisteredUser(RegisterData $data): User
    {
        return User::create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => $data->password,
            'role' => 'user',
        ]);
    }

    public function paginateWithTaskCounts(int $perPage = 10): LengthAwarePaginator
    {
        return User::query()
            ->withCount('tasks')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function allOrderedByName(): Collection
    {
        return User::query()->orderBy('name')->get();
    }

    public function updateRole(User $user, string $role): bool
    {
        return $user->update(['role' => $role]);
    }
}
