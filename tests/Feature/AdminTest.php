<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Mail\SubmissionFollowUpMail;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
        $this->admin = User::query()->where('email', 'admin@canberra.test')->firstOrFail();
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Sites')
            ->assertSee('Site Content');
    }

    public function test_editor_cannot_access_admin_area(): void
    {
        $editor = User::query()->where('email', 'editor@canberraaccount.com')->firstOrFail();

        $this->actingAs($editor)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_view_site_scoped_crud_index_pages(): void
    {
        $routes = [
            '/admin/canberra-account/pages',
            '/admin/canberra-account/services',
            '/admin/canberra-account/team',
            '/admin/canberra-account/insights',
            '/admin/canberra-account/companies',
            '/admin/canberra-account/testimonials',
            '/admin/canberra-account/faqs',
            '/admin/canberra-account/contacts',
            '/admin/canberra-group/companies',
            '/admin/canberra-group/contacts',
            '/admin/sites',
            '/admin/leads',
        ];

        foreach ($routes as $route) {
            $this->actingAs($this->admin)->get($route)->assertOk();
        }
    }

    public function test_admin_contact_status_update_sends_follow_up_email(): void
    {
        Mail::fake();

        $contact = Contact::query()->create([
            'site_key' => 'main-site',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'Hello',
            'status' => \App\Enums\ContactStatus::New,
        ]);

        $this->actingAs($this->admin)
            ->put("/admin/canberra-group/contacts/{$contact->id}", ['status' => 'replied'])
            ->assertRedirect();

        Mail::assertQueued(SubmissionFollowUpMail::class);
    }

    public function test_non_admin_user_is_rejected_from_admin_routes(): void
    {
        $user = User::factory()->create(['role' => UserRole::Viewer]);

        $this->actingAs($user)
            ->get('/admin/sites')
            ->assertForbidden();
    }

    public function test_site_module_is_not_available_for_wrong_site(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/canberra-group/pages')
            ->assertNotFound();
    }
}
