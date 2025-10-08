<?php

namespace App\Services\Actions\Comment;

use App\Enums\TaskStatus;
use App\Models\Comment;
use App\Repositories\Comment\CommentRepositoryInterface;
use App\Repositories\Task\TaskRepositoryInterface;
use App\Services\DTO\StoreCommentDTO;
use Illuminate\Validation\ValidationException;

class AddCommentAction
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository,
        protected CommentRepositoryInterface $taskCommentRepository
    ) {}

    /**
     * @throws ValidationException
     * @throws \Exception
     */
    public function run(StoreCommentDTO $dto): Comment
    {
        $task = $this->taskRepository->getById($dto->taskId);

        if ($task->status === TaskStatus::CANCELLED) {
            throw new \Exception('Can not add comment to task');
        }

        $comment = $this->taskCommentRepository->create([
            'task_id' => $dto->taskId,
            'user_id' => $dto->userId,
            'comment' => trim($dto->comment),
        ]);

        return $comment->load('user');
    }
}
