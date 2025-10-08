<?php

namespace App\Services\DTO;

use App\Http\Requests\UpdateTaskStatusRequest;

class UpdateTaskStatusDTO
{
    public function __construct(
        public int $taskId,
        public string $status,
        public ?int $userId
    ) {}

    public static function fromRequest(UpdateTaskStatusRequest $request): self
    {
        return new self(
            taskId: $request->getId(),
            status: $request->getStatus(),
            userId: $request->getUserId()
        );
    }
}
