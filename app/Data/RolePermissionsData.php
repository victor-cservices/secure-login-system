<?php

namespace App\Data;

readonly class RolePermissionsData
{
    /**
     * @param  list<string>  $routes
     */
    public function __construct(
        public array $routes,
    ) {}

    /**
     * @param  array{routes?: list<string>}  $validated
     */
    public static function fromValidated(array $validated): self
    {
        return new self(
            routes: array_values($validated['routes'] ?? []),
        );
    }
}
