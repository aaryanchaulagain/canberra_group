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
        $this->get('/asset-finance')->assertOk();
        $this->get('/asset-finance/about')->assertOk();
        $this->get('/asset-finance/services')->assertOk();
        $this->get('/asset-finance/services/vehicle-finance')->assertOk();
        $this->get('/asset-finance/industries')->assertOk();
        $this->get('/asset-finance/why-choose-us')->assertOk();
        $this->get('/asset-finance/resources')->assertOk();
        $this->get('/asset-finance/resources/what-is-asset-finance')->assertOk();
        $this->get('/asset-finance/quote')->assertOk();
        $this->get('/asset-finance/team')->assertOk();
        $this->get('/asset-finance/contact')->assertOk();
        $this->get('/asset-finance/privacy-policy')->assertOk();
        $this->get('/asset-finance/terms')->assertOk();
        $this->get('/asset-finance/disclaimer')->assertOk();
        $this->get('/advisory')->assertRedirect('/asset-finance');
        $this->get('/advisory/about')->assertRedirect('/asset-finance/about');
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
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('contacts', ['site_key' => 'cbr-home-loan']);
        $this->assertDatabaseMissing('contacts', ['site_key' => 'main-site']);
    }

    public function test_asset_finance_consultation_submission_is_scoped_with_business_details(): void
    {
        $this->post('/asset-finance/contact', [
            'first_name' => 'Business',
            'last_name' => 'Owner',
            'business_name' => 'Owner Co',
            'email' => 'owner@example.com',
            'phone' => '0400000000',
            'asset_type' => 'Vehicle',
            'preferred_contact_method' => 'Email',
            'message' => 'I need help with vehicle finance.',
            'privacy_consent' => '1',
            'hp_check' => '',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'cbr-advisory',
            'name' => 'Business Owner',
            'email' => 'owner@example.com',
            'subject' => 'Vehicle',
        ]);

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'cbr-advisory',
            'message' => "Company: Owner Co\nAsset type: Vehicle\nPreferred contact method: Email\n\nI need help with vehicle finance.",
        ]);
    }
}
