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
        $this->get('/homeloan/loans')->assertOk();
        $this->get('/advisory/services')->assertOk();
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
            'website' => '',
        ]);

        $this->assertDatabaseHas('contacts', ['site_key' => 'cbr-home-loan']);
        $this->assertDatabaseMissing('contacts', ['site_key' => 'main-site']);
    }
}
