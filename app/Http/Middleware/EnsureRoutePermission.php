<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoutePermission
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(Response::HTTP_FORBIDDEN);
        }

        if ($user->isAdmin()) {
            return $next($request);
        }

        $role = $user->roleDefinition()->with('permissions')->first();

        if (! $role || ! $role->hasRouteAccess($request->route()?->getName())) {
            abort(Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
