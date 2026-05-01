<?php

namespace App\Data;

readonly class StoreRoleData
{
    public function __construct(
        public string $name,
        public string $slug,
    ) {}

    /**
     * @param  array{name: string}  $validated
     */
    public static function fromValidated(array $validated, string $slug): self
    {
        return new self(
            name: $validated['name'],
            slug: $slug,
        );
    }
}
