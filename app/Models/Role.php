<?php

namespace App\Models;

use Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    /** @use HasFactory<RoleFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function permissions(): HasMany
    {
        return $this->hasMany(RoleRoutePermission::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role', 'slug');
    }

    public function hasRouteAccess(?string $routeName): bool
    {
        if ($this->slug === 'admin') {
            return true;
        }

        if (! $routeName) {
            return false;
        }

        return $this->permissions->contains('route_name', $routeName);
    }
}
