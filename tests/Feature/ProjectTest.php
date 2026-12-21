<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    private function user(bool $isOwner): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_owner' => $isOwner])->save();

        return $user;
    }

    public function test_guest_is_sent_to_sign_in(): void
    {
        $this->get('/projects')->assertRedirect('/login');
    }

    public function test_non_owner_is_denied(): void
    {
        $this->actingAs($this->user(false))
            ->post('/projects', ['title' => 'A', 'description' => 'B'])
            ->assertForbidden();

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_title_is_required(): void
    {
        $this->actingAs($this->user(true))
            ->post('/projects', ['description' => 'B'])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_owner_can_add_edit_and_delete(): void
    {
        $this->actingAs($this->user(true));

        $this->post('/projects', ['title' => 'A', 'description' => 'B'])->assertRedirect();
        $project = Project::sole();

        $this->put("/projects/{$project->id}", ['title' => 'C', 'description' => 'B'])->assertRedirect();
        $this->assertDatabaseHas('projects', ['title' => 'C']);

        $this->delete("/projects/{$project->id}")->assertRedirect();
        $this->assertDatabaseCount('projects', 0);
    }
}
