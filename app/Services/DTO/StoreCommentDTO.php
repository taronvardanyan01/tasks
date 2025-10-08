<?php

namespace App\Services\DTO;

use App\Http\Requests\StoreCommentRequest;

class StoreCommentDTO
{
    public function __construct(
        public int $taskId,
        public string $comment,
        public int $userId
    ) {}

    public static function fromRequest(StoreCommentRequest $request): self
    {
        return new self(
            taskId: $request->getTaskId(),
            comment: $request->getComment(),
            userId: $request->getUserId()
        );
    }
}
