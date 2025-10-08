<?php

namespace App\Services\DTO;

use App\Http\Requests\ListTasksRequest;
use App\Http\Requests\StoreTaskRequest;

class IndexTaskDTO
{
    public function __construct(
        public ?string $status,
        public ?string $priority,
        public ?int $userId,
    ) {}

    public static function fromRequest(ListTasksRequest $request): self
    {
        return new self(
            status: $request->getStatus(),
            priority: $request->getPriority(),
            userId: $request->getUserId(),
        );
    }
}
