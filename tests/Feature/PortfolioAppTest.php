<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioAppTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeProject(array $override = []): Project
    {
        static $n = 0;
        $n++;

        return Project::create(array_merge([
            'title'       => "Project Test $n",
            'slug'        => "project-test-$n",
            'description' => 'Deskripsi project test yang cukup panjang.',
            'status'      => 'published',
        ], $override));
    }

    public function test_home_page_loads(): void
    {
        $this->get(route('home'))->assertOk();
    }

    public function test_portfolio_search_and_category_filter(): void
    {
        $web    = Category::create(['name' => 'Web', 'slug' => 'web']);
        $mobile = Category::create(['name' => 'Mobile', 'slug' => 'mobile']);

        $this->makeProject(['title' => 'Toko Kopi', 'slug' => 'toko-kopi', 'category_id' => $web->id]);
        $this->makeProject(['title' => 'Aplikasi Bencana', 'slug' => 'aplikasi-bencana', 'category_id' => $mobile->id]);

        $this->get(route('portfolio.projects', ['search' => 'Kopi']))
            ->assertOk()->assertSee('Toko Kopi')->assertDontSee('Aplikasi Bencana');

        $this->get(route('portfolio.projects', ['category' => 'mobile']))
            ->assertOk()->assertSee('Aplikasi Bencana')->assertDontSee('Toko Kopi');
    }

    public function test_pagination_keeps_query_string(): void
    {
        for ($i = 0; $i < 11; $i++) {
            $this->makeProject();
        }

        $this->get(route('portfolio.projects', ['sort' => 'az']))
            ->assertOk()
            ->assertSee('sort=az', false);
    }

    public function test_draft_project_is_hidden_from_public(): void
    {
        $draft = $this->makeProject(['status' => 'draft']);

        $this->get(route('portfolio.show', $draft->slug))->assertNotFound();
    }

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        $this->get(route('projects.index'))->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_non_admin_user_gets_403(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('projects.index'))->assertForbidden();
    }

    public function test_admin_can_open_dashboard(): void
    {
        $this->actingAs($this->admin())->get(route('dashboard'))->assertOk();
    }

    public function test_admin_can_create_project_with_thumbnail(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('projects.store'), [
            'title'       => 'Project Baru Admin',
            'description' => 'Deskripsi project baru yang valid.',
            'status'      => 'published',
            'thumbnail'   => UploadedFile::fake()->image('thumb.jpg', 600, 400),
        ])->assertRedirect(route('projects.index'));

        $project = Project::where('title', 'Project Baru Admin')->firstOrFail();
        Storage::disk('public')->assertExists($project->thumbnail);
    }

    public function test_pdf_upload_is_rejected_as_thumbnail(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('projects.store'), [
            'title'       => 'Project Dengan PDF',
            'description' => 'Deskripsi project yang valid.',
            'status'      => 'draft',
            'thumbnail'   => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('thumbnail');

        $this->assertDatabaseMissing('projects', ['title' => 'Project Dengan PDF']);
    }

    public function test_replacing_thumbnail_deletes_old_file(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('projects.store'), [
            'title'       => 'Project Ganti Thumbnail',
            'description' => 'Deskripsi yang valid.',
            'status'      => 'published',
            'thumbnail'   => UploadedFile::fake()->image('lama.jpg', 600, 400),
        ]);
        $project = Project::where('title', 'Project Ganti Thumbnail')->firstOrFail();
        $oldPath = $project->thumbnail;

        $this->actingAs($admin)->put(route('projects.update', $project->id), [
            'title'       => 'Project Ganti Thumbnail',
            'description' => 'Deskripsi yang valid.',
            'status'      => 'published',
            'thumbnail'   => UploadedFile::fake()->image('baru.jpg', 600, 400),
        ]);

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($project->fresh()->thumbnail);
    }

    public function test_contact_form_saves_message_and_dispatches_job(): void
    {
        Queue::fake();

        $this->post(route('contact.store'), [
            'name'    => 'Budi',
            'email'   => 'budi@example.com',
            'subject' => 'Halo',
            'message' => 'Pesan percobaan yang cukup panjang.',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contacts', ['email' => 'budi@example.com']);
        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_contact_form_is_throttled_after_3_requests(): void
    {
        Queue::fake();
        $payload = [
            'name'    => 'Budi',
            'email'   => 'budi@example.com',
            'subject' => 'Halo',
            'message' => 'Pesan percobaan yang cukup panjang.',
        ];

        for ($i = 0; $i < 3; $i++) {
            $this->post(route('contact.store'), $payload)->assertRedirect();
        }

        $this->post(route('contact.store'), $payload)->assertStatus(429);
    }

    public function test_api_projects_returns_json_and_hides_drafts(): void
    {
        $this->makeProject(['title' => 'Publik', 'slug' => 'publik']);
        $draft = $this->makeProject(['title' => 'Rahasia Draft', 'slug' => 'rahasia-draft', 'status' => 'draft']);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonStructure(['data' => [['title', 'slug', 'summary', 'thumbnail', 'category', 'technologies']]])
            ->assertJsonMissing(['title' => 'Rahasia Draft']);

        $this->getJson('/api/projects/' . $draft->slug)->assertNotFound();
    }

    public function test_api_tags_endpoint(): void
    {
        Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);

        $this->getJson('/api/tags')
            ->assertOk()
            ->assertJsonFragment(['slug' => 'laravel']);
    }

    public function test_renaming_category_clears_cache(): void
    {
        $category = Category::create(['name' => 'Lama', 'slug' => 'lama']);
        Cache::put('portfolio.categories', 'data-lama');

        $this->actingAs($this->admin())
            ->put(route('categories.update', $category), ['name' => 'Baru'])
            ->assertRedirect(route('categories.index'));

        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Baru', 'slug' => 'lama']);
    }
}