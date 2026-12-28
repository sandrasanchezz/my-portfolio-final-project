<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_owner_can_manage_projects_and_messages(): void
    {
        $this->get('/projects')->assertRedirect('/login');
        $this->post('/projects')->assertRedirect('/login');
        $this->get('/inbox')->assertRedirect('/login');
        $this->get('/register')->assertNotFound();
        $project = Project::create(['title'=>'Original','category'=>'Web','description'=>'Demo']);
        $this->post('/contact', ['name'=>'Visitor','email'=>'visitor@example.test','subject'=>'Inquiry','message'=>'Hello']);
        $this->actingAs(User::factory()->create());
        $this->get('/projects')->assertForbidden();
        $this->post('/projects')->assertForbidden();
        $this->put('/projects/'.$project->id)->assertForbidden();
        $this->delete('/projects/'.$project->id)->assertForbidden();
        $this->get('/inbox')->assertForbidden();
        $this->patch('/inbox/1')->assertForbidden();
        $this->assertDatabaseHas('projects',['title'=>'Original']);
    }

    public function test_owner_can_save_edit_and_delete_valid_work(): void
    {
        $user = User::factory()->create();
        DB::table('portfolio_owners')->insert(['id'=>1,'user_id'=>$user->id]);
        $this->actingAs($user);
        $data = ['category'=>'Web','description'=>'A demo'];
        $this->post('/projects', $data)->assertSessionHasErrors('title');
        $this->post('/projects', $data + ['title'=>'Demo','project_url'=>'javascript:alert(1)'])->assertSessionHasErrors('project_url');
        $this->assertDatabaseCount('projects',0);
        $this->post('/projects', $data + ['title'=>'Demo'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Demo');
        $this->put('/projects/1', $data + ['title'=>'Edited'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('projects',['title'=>'Edited']);
        $this->delete('/projects/1');
        $this->assertDatabaseCount('projects',0);
    }
}
