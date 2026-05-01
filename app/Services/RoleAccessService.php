<?php

namespace App\Services;

use App\Data\AssignUserRoleData;
use App\Data\RolePermissionsData;
use App\Data\StoreRoleData;
use App\Models\Role;
use App\Models\User;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;

class RoleAccessService
{
    public function __construct(
        private readonly RoleRepository $roles,
        private readonly UserRepository $users,
    ) {}

    public function createRole(StoreRoleData $data): Role
    {
        return $this->roles->create($data);
    }

    public function updatePermissions(Role $role, RolePermissionsData $data): void
    {
        $this->roles->replaceRoutePermissions($role, $data->routes);
    }

    public function assignUserRole(User $user, AssignUserRoleData $data): bool
    {
        return $this->users->updateRole($user, $data->role);
    }
}
