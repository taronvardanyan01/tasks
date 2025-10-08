<?php

namespace App\Services\Actions\Task;

use App\Repositories\Task\TaskRepositoryInterface;
use App\Services\DTO\IndexTaskDTO;
use Illuminate\Database\Eloquent\Collection;

class ListTasksAction
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepositoryInterface
    ){}

    public function run(IndexTaskDTO $dto): Collection
    {
        return $this->taskRepositoryInterface->get($dto);
    }
}
