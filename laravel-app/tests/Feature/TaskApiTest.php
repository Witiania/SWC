<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskCreatedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task_with_attachment(): void
    {
        Notification::fake();
        Storage::fake('public');

        $user = User::factory()->create();
        $project = Project::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson("/api/projects/{$project->id}/tasks", [
            'title' => 'New Task',
            'description' => 'Task description',
            'status' => Task::STATUS_PLANNED,
            'due_date' => now()->addDay()->toDateString(),
            'assignee_id' => $user->id,
            'attachment' => UploadedFile::fake()->create('spec.pdf', 10, 'application/pdf'),
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'New Task')
            ->assertJsonPath('data.status', Task::STATUS_PLANNED)
            ->assertJsonStructure(['message', 'data' => ['id', 'attachment_url']]);

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'title' => 'New Task',
        ]);

        Notification::assertSentTo($user, TaskCreatedNotification::class);
    }

    public function test_tasks_can_be_filtered_by_status(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();

        Task::factory()->count(2)->for($project)->create(['status' => Task::STATUS_PLANNED]);
        Task::factory()->for($project)->create(['status' => Task::STATUS_DONE]);

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/projects/{$project->id}/tasks?status=".Task::STATUS_DONE);

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', Task::STATUS_DONE);
    }
}


