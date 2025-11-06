<?php

namespace App\DataTransferObjects\Task;

class TaskFilterData
{
    public function __construct(
        public readonly ?string $status,
        public readonly ?int $assigneeId,
        public readonly ?string $dueDate,
        public readonly ?string $dueDateFrom,
        public readonly ?string $dueDateTo,
    ) {
    }

    public static function fromArray(array $filters): self
    {
        return new self(
            status: $filters['status'] ?? null,
            assigneeId: isset($filters['assignee_id']) ? (int) $filters['assignee_id'] : null,
            dueDate: $filters['due_date'] ?? null,
            dueDateFrom: $filters['due_date_from'] ?? null,
            dueDateTo: $filters['due_date_to'] ?? null,
        );
    }
}


