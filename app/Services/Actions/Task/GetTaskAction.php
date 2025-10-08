<?php

namespace App\Services\Actions\Task;

use App\Repositories\Task\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class GetTaskAction
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository
    ){}

    public function run(int $id): Model
    {
        return $this->taskRepository->getById($id);
    }
}
