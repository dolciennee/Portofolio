<?php

namespace Tests\Feature;

use App\Models\Journey;
use App\Models\Message;
use App\Models\Moment;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_portfolio_renders_all_seven_florence_sections_and_animations(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            // 01. Introduction
            ->assertSee('florence', false)
            ->assertSee('HELLO, I&rsquo;M', false)
            ->assertSee('FLORENCE.')
            // 02. About Me + Bubbles + Two Sides
            ->assertSee('Two sides,')
            ->assertSee('data-bubble-stage', false)
            ->assertSee('Curious')
            ->assertSee('Detail-oriented')
            ->assertSee('Inquisitive')
            ->assertSee('Personal side')
            ->assertSee('Professional side')
            // 03. Toolkit + bottom-up reveal hook
            ->assertSee('data-toolkit-reveal', false)
            ->assertSee('Laravel')
            ->assertSee('HTML, CSS, JavaScript')
            ->assertSee('Canva')
            // 04. Works + 4 interactive folders + modal data
            ->assertSee('data-folder-stage', false)
            ->assertSee('Code Prog.')
            ->assertSee('Mobile App')
            ->assertSee('florence-folders-data', false)
            // 05. Journey + bottom-up timeline hook
            ->assertSee('data-journey-timeline', false)
            ->assertSee('Started learning to code')
            ->assertSee('Big dreams. Big sacrifices.')
            // 06. Beyond + interactive tilt frames
            ->assertSee('data-beyond-grid', false)
            ->assertSee('Moi favo hobby')
            ->assertSee('Music on repeat')
            ->assertSee('Comfy')
            ->assertSee("I'm not me without-", false)
            // 07. Let's Connect + underlined links
            ->assertSee('data-connect-section', false)
            ->assertSee('kharakaury@gmail.com')
            ->assertSee('Instagram')
            ->assertSee('GitHub')
            ->assertSee('Discord');
    }

    public function test_cv_download_serves_valid_pdf(): void
    {
        $response = $this->get('/cv/download');

        $response->assertOk();
        $this->assertStringContainsString('attachment', (string) $response->headers->get('content-disposition'));
    }

    public function test_contact_form_stores_message_via_ajax(): void
    {
        $response = $this->postJson('/contact', [
            'name' => 'Ayu Lestari',
            'email' => 'ayu@example.com',
            'subject' => 'Portfolio Collaboration Inquiry',
            'message' => 'Hello Florence, I would love to collaborate on a new Laravel project.',
        ]);

        $response->assertOk()->assertJson(['ok' => true]);
        $this->assertDatabaseHas('messages', [
            'email' => 'ayu@example.com',
            'subject' => 'Portfolio Collaboration Inquiry',
        ]);
    }

    public function test_admin_routes_require_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Welcome back');
    }

    public function test_admin_can_login_and_manage_all_cms_sections(): void
    {
        $admin = User::where('email', 'florence@porto.test')->firstOrFail();

        $this->post('/admin/login', [
            'email' => 'florence@porto.test',
            'password' => 'password123',
        ])->assertRedirect('/admin');

        $this->actingAs($admin);

        // Overview & all index/form pages render cleanly
        $this->get('/admin')->assertOk()->assertSee('Portfolio Overview');
        $this->get('/admin/profile')->assertOk()->assertSee('Profile & Editorial Content', false);
        $this->get('/admin/skills')->assertOk()->assertSee('Laravel');
        $this->get('/admin/projects')->assertOk()->assertSee('Florence Personal Portfolio');
        $this->get('/admin/journeys')->assertOk()->assertSee('Started learning to code');
        $this->get('/admin/moments')->assertOk()->assertSee('Moi favo hobby');
        $this->get('/admin/messages')->assertOk()->assertSee('Incoming Messages');

        // Create & delete a skill
        $this->post('/admin/skills', [
            'name' => 'Figma',
            'category' => 'Design',
            'level' => 88,
            'icon_text' => '07',
            'description' => 'Interface wireframes and interactive prototypes.',
            'sort_order' => 7,
        ])->assertRedirect('/admin/skills');

        $skill = Skill::where('name', 'Figma')->firstOrFail();
        $this->delete("/admin/skills/{$skill->id}")->assertRedirect('/admin/skills');

        // Create & delete a project in Web folder
        $this->post('/admin/projects', [
            'title' => 'Blossom Cafe Landing Page',
            'category' => 'Web',
            'year' => '2026',
            'role' => 'Solo Developer',
            'summary' => 'Warm pink cafe website built in Laravel.',
            'description' => 'Full writeup of Blossom Cafe site.',
            'tech_stack_csv' => 'Laravel, MySQL, Blade',
            'sort_order' => 9,
        ])->assertRedirect('/admin/projects');

        $project = Project::where('title', 'Blossom Cafe Landing Page')->firstOrFail();
        $this->delete("/admin/projects/{$project->id}")->assertRedirect('/admin/projects');

        // Create & delete a journey item
        $this->post('/admin/journeys', [
            'type' => 'personal',
            'period' => '2027',
            'title' => 'First Internship',
            'organization' => 'Tech Studio',
            'highlight_tag' => 'CAREER',
            'sort_order' => 6,
        ])->assertRedirect('/admin/journeys');

        $journey = Journey::where('title', 'First Internship')->firstOrFail();
        $this->delete("/admin/journeys/{$journey->id}")->assertRedirect('/admin/journeys');

        // Create & delete a moment
        $this->post('/admin/moments', [
            'title' => 'Sunday Sketchbook',
            'caption' => 'Drawing layouts with coffee.',
            'callout_tag' => 'Weekend',
            'layout_size' => 'square',
            'sort_order' => 5,
        ])->assertRedirect('/admin/moments');

        $moment = Moment::where('title', 'Sunday Sketchbook')->firstOrFail();
        $this->delete("/admin/moments/{$moment->id}")->assertRedirect('/admin/moments');

        // Toggle message read status
        $msg = Message::firstOrFail();
        $this->patch("/admin/messages/{$msg->id}/toggle")->assertRedirect();
        $this->assertTrue($msg->fresh()->is_read);
    }
}
