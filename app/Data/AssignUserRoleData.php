<?php

namespace App\Data;

readonly class AssignUserRoleData
{
    public function __construct(
        public string $role,
    ) {}

    /**
     * @param  array{role: string}  $validated
     */
    public static function fromValidated(array $validated): self
    {
        return new self(
            role: $validated['role'],
        );
    }
}
