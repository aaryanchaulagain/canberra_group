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
            '/admin/cbr-advisory/overview',
            '/admin/cbr-advisory/insights',
            '/admin/cbr-advisory/about',
            '/admin/cbr-advisory/team',
            '/admin/cbr-advisory/testimonials',
            '/admin/cbr-advisory/contacts',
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
            ->from("/admin/canberra-group/contacts")
            ->put("/admin/canberra-group/contacts/{$contact->id}", ['status' => 'approved'])
            ->assertRedirect();

        Mail::assertQueued(SubmissionFollowUpMail::class, function (SubmissionFollowUpMail $mail) {
            return $mail->statusLabel === 'Approved'
                && $mail->siteName === 'Canberra Financial Group'
                && $mail->envelope()->subject === '[Canberra Financial Group] Your enquiry has been approved';
        });

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'status' => 'approved',
        ]);
    }

    public function test_admin_can_reject_contact_and_notify_user(): void
    {
        Mail::fake();

        $contact = Contact::query()->create([
            'site_key' => 'canberra-account',
            'name' => 'Account User',
            'email' => 'account@example.com',
            'message' => 'Need help',
            'status' => \App\Enums\ContactStatus::New,
        ]);

        $this->actingAs($this->admin)
            ->from('/admin/canberra-account/contacts')
            ->put("/admin/canberra-account/contacts/{$contact->id}", ['status' => 'rejected'])
            ->assertRedirect();

        Mail::assertQueued(SubmissionFollowUpMail::class, function (SubmissionFollowUpMail $mail) {
            return $mail->statusLabel === 'Rejected';
        });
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

    public function test_admin_can_edit_site_scoped_team_member(): void
    {
        $teamMember = \App\Models\TeamMember::query()
            ->where('site_key', 'canberra-account')
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->get("/admin/canberra-account/team/{$teamMember->id}/edit")
            ->assertOk();
    }

    public function test_admin_can_update_article_without_slug_conflict(): void
    {
        $article = \App\Models\Article::query()
            ->where('site_key', 'cbr-home-loan')
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->put("/admin/cbr-homeloan/insights/{$article->id}", [
                'site_key' => 'cbr-home-loan',
                'title' => $article->title,
                'status' => $article->status->value,
                'excerpt' => $article->excerpt,
                'content' => $article->content,
                'published_at' => optional($article->published_at)->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();
    }

    public function test_cbr_home_loan_blog_renders_uploaded_article_image_url(): void
    {
        $article = \App\Models\Article::query()->create([
            'site_key' => 'cbr-home-loan',
            'title' => 'Image path test article',
            'slug' => 'image-path-test-article',
            'excerpt' => 'Testing uploaded image paths.',
            'content' => '<p>Image test content.</p>',
            'image' => 'storage/uploads/articles/test-image.jpg',
            'status' => \App\Enums\ContentStatus::Published,
            'published_at' => now(),
        ]);

        $this->get('/homeloan/blogs/'.$article->slug)
            ->assertOk()
            ->assertSee(public_upload_url($article->image), false)
            ->assertDontSee('storage/storage/', false);
    }

    public function test_asset_finance_admin_can_publish_article_and_draft_is_hidden_publicly(): void
    {
        $draft = \App\Models\Article::query()->create([
            'site_key' => 'cbr-advisory',
            'title' => 'Draft Asset Finance Guide',
            'slug' => 'draft-asset-finance-guide',
            'excerpt' => 'Draft only',
            'content' => '<p>Hidden draft</p>',
            'status' => \App\Enums\ContentStatus::Draft,
            'published_at' => now(),
        ]);

        $this->get('/asset-finance/resources/'.$draft->slug)->assertNotFound();

        $this->actingAs($this->admin)
            ->put("/admin/cbr-advisory/insights/{$draft->id}", [
                'site_key' => 'cbr-advisory',
                'title' => $draft->title,
                'status' => 'published',
                'excerpt' => $draft->excerpt,
                'content' => $draft->content,
                'is_featured' => '1',
                'published_at' => now()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->get('/asset-finance/resources/'.$draft->slug)->assertOk();
        $this->assertDatabaseHas('articles', [
            'id' => $draft->id,
            'status' => 'published',
            'is_featured' => 1,
        ]);
    }

    public function test_asset_finance_admin_can_update_about_ceo_settings(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/cbr-advisory/about', [
                'ceo_name' => 'Alex Example',
                'ceo_title' => 'Chief Executive Officer',
                'ceo_company_label' => 'CBR Asset Finance',
                'ceo_quote' => 'Clear information supports better decisions.',
                'ceo_bio' => "First paragraph.\n\nSecond paragraph.",
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('settings', [
            'site_key' => 'cbr-advisory',
            'key' => 'ceo_name',
            'value' => 'Alex Example',
        ]);

        $this->get('/asset-finance/about')
            ->assertOk()
            ->assertSee('Alex Example');
    }

    public function test_unpublished_testimonial_is_hidden_on_asset_finance_home(): void
    {
        \App\Models\Testimonial::query()->create([
            'site_key' => 'cbr-advisory',
            'name' => 'Hidden Client',
            'review' => 'This should not appear publicly.',
            'status' => \App\Enums\ContentStatus::Draft,
            'is_featured' => true,
        ]);

        \App\Models\Testimonial::query()->create([
            'site_key' => 'cbr-advisory',
            'name' => 'Visible Client',
            'company' => 'Visible Co',
            'review' => 'Clear and professional support throughout.',
            'status' => \App\Enums\ContentStatus::Published,
            'is_featured' => true,
            'display_order' => 1,
        ]);

        $this->get('/asset-finance')
            ->assertOk()
            ->assertSee('Visible Client')
            ->assertDontSee('Hidden Client');
    }
}
