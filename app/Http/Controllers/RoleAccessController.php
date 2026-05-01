<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignUserRoleRequest;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRolePermissionsRequest;
use App\Models\Role;
use App\Models\User;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use App\Services\RoleAccessService;
use App\Support\ManageableRoutes;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleAccessController extends Controller
{
    public function __construct(
        private readonly RoleRepository $roles,
        private readonly RoleAccessService $roleAccess,
        private readonly UserRepository $users,
    ) {}

    public function index(): View
    {
        return view('admin.roles', [
            'roles' => $this->roles->allForAccessManagement(),
            'users' => $this->users->allOrderedByName(),
            'routes' => ManageableRoutes::all(),
        ]);
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $this->roleAccess->createRole($request->toDto());

        return redirect()->route('admin.roles.index')->with('status', 'Role created.');
    }

    public function updatePermissions(UpdateRolePermissionsRequest $request, Role $role): RedirectResponse
    {
        $this->roleAccess->updatePermissions($role, $request->toDto());

        return redirect()->route('admin.roles.index')->with('status', 'Role permissions updated.');
    }

    public function assignUserRole(AssignUserRoleRequest $request, User $user): RedirectResponse
    {
        $this->roleAccess->assignUserRole($user, $request->toDto());

        return redirect()->route('admin.roles.index')->with('status', 'User role updated.');
    }
}
