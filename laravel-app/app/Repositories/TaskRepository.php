<?php

namespace App\Repositories;

use App\DataTransferObjects\Task\TaskCreateData;
use App\DataTransferObjects\Task\TaskFilterData;
use App\DataTransferObjects\Task\TaskUpdateData;
use App\Models\Project;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

class TaskRepository implements TaskRepositoryInterface
{
    public function paginate(Project $project, TaskFilterData $filters, int $perPage): LengthAwarePaginator
    {
        $query = $project->tasks()->with(['assignee']);

        if ($filters->status) {
            $query->where('status', $filters->status);
        }

        if ($filters->assigneeId) {
            $query->where('assignee_id', $filters->assigneeId);
        }

        if ($filters->dueDate) {
            $query->whereDate('due_date', $filters->dueDate);
        }

        if ($filters->dueDateFrom) {
            $query->whereDate('due_date', '>=', $filters->dueDateFrom);
        }

        if ($filters->dueDateTo) {
            $query->whereDate('due_date', '<=', $filters->dueDateTo);
        }

        return $query
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(Project $project, TaskCreateData $data, ?UploadedFile $attachment = null): Task
    {
        $task = $project->tasks()->create($data->toArray());

        if ($attachment) {
            $task->addMedia($attachment)->toMediaCollection('attachments');
        }

        return $task->fresh(['assignee']);
    }

    public function update(Task $task, TaskUpdateData $data, ?UploadedFile $attachment = null): Task
    {
        $task->fill($data->toArray());
        $task->save();

        if ($data->removeAttachment) {
            $task->clearMediaCollection('attachments');
        }

        if ($attachment) {
            $task->clearMediaCollection('attachments');
            $task->addMedia($attachment)->toMediaCollection('attachments');
        }

        return $task->fresh(['assignee']);
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }
}


