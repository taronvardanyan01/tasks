<?php

namespace App\Repositories\Task;

use App\Models\Task;
use App\Services\DTO\IndexTaskDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface TaskRepositoryInterface
{
    public function get(IndexTaskDTO $dto): Collection;
    public function getById(int $id): Model;
    public function create(array $data): Model;
    public function update($task, array $data): Task;
}
