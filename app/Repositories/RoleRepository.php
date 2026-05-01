<?php

namespace App\Repositories;

use App\Data\StoreRoleData;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RoleRepository
{
    public function allForAccessManagement(): Collection
    {
        return Role::query()
            ->with(['permissions', 'users'])
            ->orderByRaw("CASE WHEN slug = 'admin' THEN 0 WHEN slug = 'user' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->get();
    }

    public function create(StoreRoleData $data): Role
    {
        return Role::create([
            'name' => $data->name,
            'slug' => $data->slug,
        ]);
    }

    /**
     * @param  list<string>  $routeNames
     */
    public function replaceRoutePermissions(Role $role, array $routeNames): void
    {
        DB::transaction(function () use ($role, $routeNames): void {
            $role->permissions()->delete();

            foreach ($routeNames as $routeName) {
                $role->permissions()->create(['route_name' => $routeName]);
            }
        });
    }
}
