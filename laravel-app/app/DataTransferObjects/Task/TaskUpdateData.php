<?php

namespace App\DataTransferObjects\Task;

use Carbon\CarbonImmutable;

class TaskUpdateData
{
    public function __construct(
        public readonly ?string $title,
        public readonly bool $hasTitle,
        public readonly ?string $description,
        public readonly bool $hasDescription,
        public readonly ?string $status,
        public readonly bool $hasStatus,
        public readonly ?CarbonImmutable $dueDate,
        public readonly bool $hasDueDate,
        public readonly ?int $assigneeId,
        public readonly bool $hasAssignee,
        public readonly bool $removeAttachment,
    ) {
    }

    public static function fromArray(array $payload): self
    {
        $hasDueDate = array_key_exists('due_date', $payload);

        return new self(
            title: $payload['title'] ?? null,
            hasTitle: array_key_exists('title', $payload),
            description: $payload['description'] ?? null,
            hasDescription: array_key_exists('description', $payload),
            status: $payload['status'] ?? null,
            hasStatus: array_key_exists('status', $payload),
            dueDate: $hasDueDate && $payload['due_date'] !== null ? CarbonImmutable::parse($payload['due_date']) : null,
            hasDueDate: $hasDueDate,
            assigneeId: array_key_exists('assignee_id', $payload) ? (int) $payload['assignee_id'] : null,
            hasAssignee: array_key_exists('assignee_id', $payload),
            removeAttachment: (bool) ($payload['remove_attachment'] ?? false),
        );
    }

    public function toArray(): array
    {
        $data = [];

        if ($this->hasTitle) {
            $data['title'] = $this->title;
        }

        if ($this->hasDescription) {
            $data['description'] = $this->description;
        }

        if ($this->hasStatus) {
            $data['status'] = $this->status;
        }

        if ($this->hasDueDate) {
            $data['due_date'] = $this->dueDate?->toDateString();
        }

        if ($this->hasAssignee) {
            $data['assignee_id'] = $this->assigneeId;
        }

        return $data;
    }
}


