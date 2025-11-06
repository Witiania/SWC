<?php

namespace App\DataTransferObjects\Task;

use Carbon\CarbonImmutable;

class TaskCreateData
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $description,
        public readonly string $status,
        public readonly ?CarbonImmutable $dueDate,
        public readonly ?int $assigneeId,
    ) {
    }

    public static function fromArray(array $payload): self
    {
        return new self(
            title: $payload['title'],
            description: $payload['description'] ?? null,
            status: $payload['status'],
            dueDate: isset($payload['due_date']) ? CarbonImmutable::parse($payload['due_date']) : null,
            assigneeId: isset($payload['assignee_id']) ? (int) $payload['assignee_id'] : null,
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'due_date' => $this->dueDate?->toDateString(),
            'assignee_id' => $this->assigneeId,
        ];
    }
}


