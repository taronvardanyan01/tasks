<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetTaskByIdRequest;
use App\Services\DTO\IndexTaskDTO;
use App\Services\DTO\StoreTaskDTO;
use App\Http\Resources\TaskResource;
use App\Http\Requests\ListTasksRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Services\DTO\UpdateTaskStatusDTO;
use App\Services\Actions\Task\GetTaskAction;
use App\Services\Actions\Task\StoreTaskAction;
use App\Services\Actions\Task\ListTasksAction;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Services\Actions\Task\UpdateTaskStatusAction;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TaskController extends Controller
{
    public function __construct(
        private readonly GetTaskAction          $getTaskAction,
        private readonly ListTasksAction        $listTasksAction,
        private readonly StoreTaskAction        $storeTaskAction,
        private readonly UpdateTaskStatusAction $updateTaskStatusAction,
    ) {}


    public function index(ListTasksRequest $request): ResourceCollection
    {
        $dto = IndexTaskDTO::fromRequest($request);

        $tasks = $this->listTasksAction->run($dto);

        return TaskResource::collection($tasks);
    }

    public function getById(GetTaskByIdRequest $request): TaskResource
    {
        $data = $this->getTaskAction->run($request->getId());

        return new TaskResource($data);
    }

    /**
     * @throws \Throwable
     */
    public function store(StoreTaskRequest $request): TaskResource
    {
        $dto = StoreTaskDTO::fromRequest($request);

        $task = $this->storeTaskAction->run($dto);

        return new TaskResource($task);
    }

    /**
     * @throws \Throwable
     */
    public function updateStatus(UpdateTaskStatusRequest $request): TaskResource
    {
        $dto = UpdateTaskStatusDTO::fromRequest($request);

        $task = $this->updateTaskStatusAction->run($dto);

        return new TaskResource($task);
    }
}
