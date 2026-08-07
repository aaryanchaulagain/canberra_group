<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class RouteTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
    }

    public function test_main_site_home_returns_success(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_subsite_home_pages_return_success(): void
    {
        $this->get('/account')->assertOk();
        $this->get('/homeloan')->assertOk();
        $this->get('/asset-finance')->assertOk();
        $this->get('/advisory')->assertRedirect('/asset-finance');
    }

    public function test_auth_login_page_returns_success(): void
    {
        $this->get('/auth/login')->assertOk();
    }

    public function test_admin_login_redirects_guests_from_dashboard(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_sitemap_returns_xml(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml');
    }

    public function test_robots_txt_returns_plain_text(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap:');
    }
}
