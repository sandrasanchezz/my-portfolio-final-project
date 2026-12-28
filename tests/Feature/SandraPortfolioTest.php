<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SandraPortfolioTest extends TestCase
{
    use RefreshDatabase;

    private function signInOwner(): void
    {
        $owner = User::factory()->create();
        DB::table('portfolio_owners')->insert(['id' => 1, 'user_id' => $owner->id]);
        $this->actingAs($owner);
    }

    public function test_the_seed_shows_the_three_original_projects_once(): void
    {
        $this->seed();
        $this->seed();
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('projects', 3)
            ->where('projects.0.title', 'PHISMETS Dashboard System')
            ->where('projects.1.image', 'generalassembly.png')
            ->where('projects.2.title', 'Laundry Management System')
        );
    }

    public function test_messages_are_validated_private_and_can_be_marked_read(): void
    {
        $fields = ['name' => 'Visitor', 'email' => 'visitor@example.test', 'message' => 'Demo contact'];
        $this->post('/contact', $fields)->assertSessionHasErrors('subject');
        $this->assertDatabaseCount('messages', 0);
        $this->post('/contact', $fields + ['subject' => 'Design question'])->assertSessionHasNoErrors();
        $message = Message::firstOrFail();
        $this->assertNull($message->read_at);
        $this->get('/')->assertDontSee('Demo contact');
        $this->signInOwner();
        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page->where('unreadCount', 1));
        $this->get('/inbox')->assertInertia(fn (Assert $page) => $page
            ->where('messages.0.subject', 'Design question')->where('messages.0.message', 'Demo contact'));
        $this->patch('/inbox/'.$message->id)->assertSessionHasNoErrors();
        $this->assertNotNull($message->fresh()->read_at);
        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page->where('unreadCount', 0));
    }

    public function test_cover_is_optional_and_only_image_filenames_are_accepted(): void
    {
        $this->signInOwner();
        $project = ['title' => 'Photo demo', 'category' => 'Design', 'description' => 'Sample'];
        $this->post('/projects', $project + ['image' => '../avatar.jpg'])->assertSessionHasErrors('image');
        $this->assertDatabaseCount('projects', 0);
        $this->post('/projects', $project + ['image' => 'missing-demo.png'])->assertSessionHasNoErrors();
        $this->get('/')->assertInertia(fn (Assert $page) => $page->where('projects.0.cover_url', null));
        $this->put('/projects/1', $project + ['image' => 'design-final.webp'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('projects', ['image' => 'design-final.webp']);
    }

    public function test_one_owner_can_be_registered_through_the_terminal(): void
    {
        $this->artisan('portfolio:owner')
            ->expectsQuestion('Name', 'Demo')
            ->expectsQuestion('Email', 'owner@example.test')
            ->expectsQuestion('Password (at least 12 characters)', 'Example-For-Tests-Only-23')
            ->assertSuccessful();
        $this->artisan('portfolio:owner')->assertFailed();
        $this->artisan('portfolio:owner --if-missing')->assertSuccessful();
        $this->assertDatabaseCount('portfolio_owners', 1);
        $this->assertDatabaseCount('users', 1);
    }
}
