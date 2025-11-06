<?php

namespace App\Services;

use App\DataTransferObjects\Task\TaskCreateData;
use App\DataTransferObjects\Task\TaskFilterData;
use App\DataTransferObjects\Task\TaskUpdateData;
use App\Events\TaskCreated;
use App\Models\Project;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function __construct(private readonly TaskRepositoryInterface $tasks)
    {
    }

    public function list(Project $project, array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->tasks->paginate(
            project: $project,
            filters: TaskFilterData::fromArray($filters),
            perPage: $perPage
        );
    }

    public function create(Project $project, array $data, ?UploadedFile $attachment = null): Task
    {
        return DB::transaction(function () use ($project, $data, $attachment) {
            $task = $this->tasks->create(
                project: $project,
                data: TaskCreateData::fromArray(Arr::except($data, ['attachment'])),
                attachment: $attachment,
            );

            event(new TaskCreated($task));

            return $task;
        });
    }

    public function update(Task $task, array $data, ?UploadedFile $attachment = null): Task
    {
        return DB::transaction(function () use ($task, $data, $attachment) {
            return $this->tasks->update(
                task: $task,
                data: TaskUpdateData::fromArray($data),
                attachment: $attachment,
            );
        });
    }

    public function delete(Task $task): void
    {
        $this->tasks->delete($task);
    }
}


