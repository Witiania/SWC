<?php

namespace App\Repositories\Contracts;

use App\DataTransferObjects\Task\TaskCreateData;
use App\DataTransferObjects\Task\TaskFilterData;
use App\DataTransferObjects\Task\TaskUpdateData;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

interface TaskRepositoryInterface
{
    public function paginate(Project $project, TaskFilterData $filters, int $perPage): LengthAwarePaginator;

    public function create(Project $project, TaskCreateData $data, ?UploadedFile $attachment = null): Task;

    public function update(Task $task, TaskUpdateData $data, ?UploadedFile $attachment = null): Task;

    public function delete(Task $task): void;
}


