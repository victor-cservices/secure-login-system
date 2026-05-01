<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->hasCurrentRouteAccess($user)
            ? Response::allow()
            : Response::deny('Your role cannot view products.');
    }

    public function create(User $user): Response
    {
        return $this->hasCurrentRouteAccess($user)
            ? Response::allow()
            : Response::deny('Your role cannot create products.');
    }

    public function update(User $user, Product $product): Response
    {
        return $this->hasCurrentRouteAccess($user)
            ? Response::allow()
            : Response::deny('Your role cannot update products.');
    }

    public function delete(User $user, Product $product): Response
    {
        return $this->hasCurrentRouteAccess($user)
            ? Response::allow()
            : Response::deny('Your role cannot delete products.');
    }

    private function hasCurrentRouteAccess(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $role = $user->roleDefinition()->with('permissions')->first();

        return (bool) $role?->hasRouteAccess(request()->route()?->getName());
    }
}
