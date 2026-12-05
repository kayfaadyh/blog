<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_page_lists_published_project(): void
    {
        Project::factory()->create([
            'title' => 'Project Terbit Uji',
            'status' => 'published',
        ]);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Project Terbit Uji');
    }

    public function test_draft_project_is_not_shown_on_projects_page(): void
    {
        Project::factory()->create([
            'title' => 'Project Draft Rahasia',
            'status' => 'draft',
        ]);

        $this->get('/projects')
            ->assertOk()
            ->assertDontSee('Project Draft Rahasia');
    }

    public function test_project_detail_opens_by_slug(): void
    {
        $project = Project::factory()->create([
            'title' => 'Project Detail Uji',
            'status' => 'published',
        ]);

        $this->get('/projects/' . $project->slug)
            ->assertOk()
            ->assertSee('Project Detail Uji');
    }

    public function test_unknown_project_slug_returns_404(): void
    {
        $this->get('/projects/slug-yang-tidak-ada')
            ->assertNotFound();
    }
}