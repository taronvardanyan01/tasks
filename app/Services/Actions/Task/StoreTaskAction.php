<?php

namespace App\Services\Actions\Task;

use App\Enums\NotificationType;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\UserPosition;
use App\Jobs\SendTaskNotificationJob;
use App\Models\Task;
use App\Repositories\Task\TaskRepositoryInterface;
use App\Repositories\User\UserRepositoryInterface;
use App\Services\DTO\StoreTaskDTO;
use Illuminate\Support\Facades\DB;

class StoreTaskAction
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository,
        protected UserRepositoryInterface $userRepository,
    ) {}

    /**
     * @throws \Throwable
     */
    public function run(StoreTaskDTO $dto): Task
    {
        DB::beginTransaction();
        try {
            $user = null;
            $userId = null;
            if ($dto->userId) {
                $user = $this->userRepository->getById($dto->userId);

                $userId = $user->id;
            }

            if (!$user) {
                $user = $this->userRepository->getByPosition(UserPosition::MANAGER->value);

                $userId = $user->id;
            }

            $status = $dto->priority === TaskPriority::HIGH->value ? TaskStatus::IN_PROGRESS : TaskStatus::NEW;

            $task = $this->taskRepository->create([
                'title'       => trim($dto->title),
                'description' => $dto->description,
                'user_id'     => $userId,
                'status'      => $status,
                'priority'    => $dto->priority ?? TaskPriority::NORMAL->value,
            ]);

            if ($task->priority === TaskPriority::HIGH) {
                SendTaskNotificationJob::dispatch($task->id, NotificationType::TASK_ASSIGNED->value);
            }

            DB::commit();
            return $task;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}

