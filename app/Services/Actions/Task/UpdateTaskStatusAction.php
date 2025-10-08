<?php

namespace App\Services\Actions\Task;

use App\Enums\NotificationType;
use App\Enums\TaskStatus;
use App\Jobs\SendTaskNotificationJob;
use App\Models\Task;
use App\Repositories\Comment\CommentRepositoryInterface;
use App\Repositories\Task\TaskRepositoryInterface;
use App\Repositories\User\UserRepositoryInterface;
use App\Services\DTO\UpdateTaskStatusDTO;
use Illuminate\Support\Facades\DB;

readonly class UpdateTaskStatusAction
{
    public function __construct(
        private UserRepositoryInterface        $userRepository,
        private TaskRepositoryInterface        $taskRepository,
        private CommentRepositoryInterface $comments
    ) {}

    /**
     * @throws \Throwable
     */
    public function run(UpdateTaskStatusDTO $dto): Task
    {
        $task = $this->taskRepository->getById($dto->taskId);

        DB::beginTransaction();
        try {
            $oldStatus = $task->status;

            $task = $this->taskRepository->update($task, ['status' => $dto->status]);

            if ($dto->status === TaskStatus::COMPLETED->value) {
                $userName = 'System';

                $user = $this->userRepository->getById($dto->userId);

                if ($dto->userId) {
                    $userName = $user->name;
                }

                $this->comments->create([
                    'task_id' => $task->id,
                    'user_id' => $dto->userId,
                    'comment' => "Task completed by {$userName}",
                ]);
            }

            if ($oldStatus !== $dto->status) {
                SendTaskNotificationJob::dispatch($task->id, NotificationType::STATUS_CHANGED->value);
            }

            DB::commit();
            return $task;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}

