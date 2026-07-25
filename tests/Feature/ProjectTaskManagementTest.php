<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_title_is_required(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('projects.store'), [
                'title' => '',
                'description' => 'Missing title should fail.',
            ]);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_user_cannot_view_another_users_project(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherProject = $otherUser->projects()->create([
            'title' => 'Private Project',
            'description' => 'Only the owner should see this.',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('projects.show', $otherProject));

        $response->assertForbidden();
    }

    public function test_user_can_create_filter_and_complete_tasks(): void
    {
        $user = User::factory()->create();
        $project = $user->projects()->create([
            'title' => 'Course Project',
            'description' => 'Laravel assignment work.',
        ]);

        $this
            ->actingAs($user)
            ->post(route('projects.tasks.store', $project), [
                'title' => 'Record demo',
                'description' => 'Show the task flow.',
                'status' => Task::STATUS_TODO,
            ])
            ->assertRedirect(route('projects.show', $project));

        $task = $project->tasks()->firstOrFail();

        $this
            ->actingAs($user)
            ->get(route('projects.show', ['project' => $project, 'status' => Task::STATUS_TODO]))
            ->assertOk()
            ->assertSee('Record demo')
            ->assertSee('To Do');

        $this
            ->actingAs($user)
            ->put(route('projects.tasks.update', [$project, $task]), [
                'title' => 'Record demo',
                'description' => 'Show the task flow.',
                'status' => Task::STATUS_DONE,
            ])
            ->assertRedirect(route('projects.show', $project))
            ->assertSessionHas('success', 'Task "Record demo" was marked Done.');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => Task::STATUS_DONE,
        ]);
    }

    public function test_status_must_be_valid(): void
    {
        $user = User::factory()->create();
        $project = $user->projects()->create([
            'title' => 'Course Project',
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('projects.tasks.store', $project), [
                'title' => 'Bad status',
                'description' => null,
                'status' => 'blocked',
            ]);

        $response->assertSessionHasErrors('status');
        $this->assertDatabaseCount('tasks', 0);
    }
}
