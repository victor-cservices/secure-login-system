<?php

namespace App\Data;

readonly class TaskData
{
    public function __construct(
        public string $title,
        public ?string $description,
        public bool $isCompleted,
        public ?int $userId,
    ) {}

    /**
     * @param  array{title: string, description?: string|null, is_completed?: mixed, user_id?: int|string|null}  $validated
     */
    public static function fromValidated(array $validated, bool $isCompleted): self
    {
        return new self(
            title: $validated['title'],
            description: $validated['description'] ?? null,
            isCompleted: $isCompleted,
            userId: isset($validated['user_id']) ? (int) $validated['user_id'] : null,
        );
    }

    /**
     * @return array{title: string, description: string|null, is_completed: bool, user_id: int}
     */
    public function toPersistenceArray(int $ownerId): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'is_completed' => $this->isCompleted,
            'user_id' => $ownerId,
        ];
    }
}
