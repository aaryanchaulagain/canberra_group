<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class SubsiteRoutingTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
    }

    public function test_subsite_pages_resolve_under_path_prefix(): void
    {
        $this->get('/account/about')->assertOk();
        $this->get('/account/services')->assertOk();
        $this->get('/account/services/taxation-advisory-compliance')->assertOk();
        $this->get('/account/services/self-managed-super-funds-smsf')->assertOk();
        $this->get('/account/services/business-advisory-growth-strategy')->assertOk();
        $this->get('/account/services/accounting-financial-reporting')->assertOk();
        $this->get('/account/services/business-structuring-asset-protection')->assertOk();
        $this->get('/account/services/tax-planning-wealth-strategies')->assertOk();
        $this->get('/homeloan/loans')->assertRedirect();
        $this->get('/homeloan/services')->assertOk();
        $this->get('/homeloan/calculators')->assertOk();
        $this->get('/homeloan/blogs')->assertOk();
        $this->get('/homeloan/faqs')->assertOk();
        $this->get('/homeloan/contact')->assertOk();
        $this->get('/advisory')->assertOk();
        $this->get('/advisory/about')->assertOk();
        $this->get('/advisory/services')->assertOk();
        $this->get('/advisory/services/business-advisory')->assertOk();
        $this->get('/advisory/resources')->assertOk();
        $this->get('/advisory/resources/how-to-improve-business-cash-flow')->assertOk();
        $this->get('/advisory/team')->assertOk();
        $this->get('/advisory/contact')->assertOk();
        $this->get('/advisory/privacy-policy')->assertOk();
        $this->get('/advisory/terms')->assertOk();
        $this->get('/advisory/disclaimer')->assertOk();
    }

    public function test_wrong_site_prefix_returns_not_found(): void
    {
        $this->get('/account/homeloan')->assertNotFound();
    }

    public function test_contact_submissions_are_scoped_to_site(): void
    {
        $this->post('/homeloan/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'Loan question',
            'hp_check' => '',
        ]);

        $this->assertDatabaseHas('contacts', ['site_key' => 'cbr-home-loan']);
        $this->assertDatabaseMissing('contacts', ['site_key' => 'main-site']);
    }

    public function test_advisory_consultation_submission_is_scoped_with_business_details(): void
    {
        $this->post('/advisory/contact', [
            'name' => 'Business Owner',
            'company' => 'Owner Co',
            'email' => 'owner@example.com',
            'phone' => '0400000000',
            'service_interested' => 'Cash Flow Planning',
            'business_stage' => 'Growing business',
            'preferred_contact_method' => 'Email',
            'message' => 'I need help with cash flow.',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'cbr-advisory',
            'name' => 'Business Owner',
            'email' => 'owner@example.com',
            'subject' => 'Cash Flow Planning',
        ]);

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'cbr-advisory',
            'message' => "Preferred contact method: Email\n\nBusiness stage: Growing business\n\nCompany: Owner Co\n\nI need help with cash flow.",
        ]);
    }
}
