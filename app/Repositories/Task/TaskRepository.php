<?php

namespace App\Repositories\Task;

use App\Models\Task;
use App\Services\DTO\IndexTaskDTO;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class TaskRepository implements TaskRepositoryInterface
{
    private function query(): Builder
    {
        return Task::query();
    }

    public function get(IndexTaskDTO $dto): Collection
    {
        return Task::with(['comments.user', 'user'])
            ->when($dto->status, function ($query, $dto) {
                return $query->where('status', $dto->status);
            })
            ->when($dto->priority, function ($query, $dto) {
                return $query->where('priority', $dto->priority);
            })
            ->when($dto->userId, function ($query, $dto) {
                return $query->where('user_id', $dto->userId);
            })
            ->orderByDesc('created_at')
            ->get();
    }

    public function getById(int $id): Model
    {
        return $this->query()
            ->with(['user', 'comments.user'])
            ->where('id', $id)
            ->firstOrFail();
    }

    public function create(array $data): Model
    {
        return $this->query()->create($data);
    }

    public function update($task, array $data): Task
    {
        $task->update($data);
        return $task;
    }
}
