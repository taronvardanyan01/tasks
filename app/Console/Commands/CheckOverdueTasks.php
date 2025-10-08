<?php

namespace App\Console\Commands;

use App\Enums\NotificationType;
use App\Enums\TaskStatus;
use App\Enums\UserPosition;
use App\Jobs\SendTaskNotificationJob;
use App\Models\Task;
use App\Models\User;
use App\Repositories\Comment\CommentRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckOverdueTasks extends Command
{
    protected $signature = 'tasks:check-overdue {--dry-run : Show what would be done without making changes}';
    protected $description = 'Check tasks in_progress older than 7 days, add comment, dispatch notification';

    public function handle(CommentRepositoryInterface $taskCommentRepository)
    {
        $dryRun = $this->option('dry-run');

        $overdueTasks = Task::where('status', TaskStatus::IN_PROGRESS)
            ->where('created_at', '<', Carbon::now()->subDays(7))
            ->get();

        $count = $overdueTasks->count();
        $this->info("Found {$count} overdue tasks.");

        if ($dryRun) {
            return 0;
        }

        $systemUser = User::where('position', UserPosition::MANAGER)->first() ?? User::first();

        foreach ($overdueTasks as $task) {
            $taskCommentRepository->create([
                'task_id' => $task->id,
                'user_id' => $systemUser?->id,
                'comment' => "Task is overdue! Created {$task->created_at->format('Y-m-d')}",
            ]);

            SendTaskNotificationJob::dispatch($task->id, NotificationType::OVERDUE->value);
        }

        $this->info('Overdue tasks processed successfully.');
        return 0;
    }
}
