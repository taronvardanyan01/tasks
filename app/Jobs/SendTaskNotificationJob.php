<?php

namespace App\Jobs;

use App\Enums\NotificationType;
use App\Enums\UserPosition;
use App\Repositories\Notification\NotificationRepositoryInterface;
use App\Repositories\Task\TaskRepositoryInterface;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendTaskNotificationJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public function __construct(
        private readonly int $taskId,
        private readonly string $type
    ) {}

    public function handle(
        NotificationRepositoryInterface $taskNotificationRepository,
        TaskRepositoryInterface         $taskRepository,
        UserRepositoryInterface         $userRepository
    ): void
    {
        $task = $taskRepository->getById($this->taskId);

        $managers = $userRepository->getByPosition(UserPosition::MANAGER->value);

        if ($managers->isEmpty()) return;

        $message = $this->getMessageForType($this->type, $task);

        $rows = $managers->map(fn($manager) => [
            'task_id' => $task->id,
            'user_id' => $manager->id,
            'message' => $message,
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();

        $taskNotificationRepository->insert($rows);

        Log::info("Task notification sent", [
            'task_id' => $task->id,
            'type' => $this->type,
            'managers_count' => $managers->count()
        ]);
    }

    private function getMessageForType(string $type, $task): string
    {
        return match ($type) {
            NotificationType::TASK_ASSIGNED->value => "High priority task '{$task->title}' has been assigned",
            NotificationType::STATUS_CHANGED->value => "Task '{$task->title}' status changed to {$task->status->label()}",
            NotificationType::OVERDUE->value => "Task '{$task->title}' is overdue",
            default => "Task '{$task->title}' notification"
        };
    }
}
