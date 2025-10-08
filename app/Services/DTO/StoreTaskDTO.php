<?php

namespace App\Services\DTO;

use App\Http\Requests\StoreTaskRequest;

class StoreTaskDTO
{
    public function __construct(
        public string $title,
        public ?string $description,
        public ?int $userId,
        public ?string $priority,
    ) {}

    public static function fromRequest(StoreTaskRequest $request): self
    {
        return new self(
            title: $request->getTitle(),
            description: $request->getDescription(),
            userId: $request->getUserId(),
            priority: $request->getPriority()
        );
    }
}
