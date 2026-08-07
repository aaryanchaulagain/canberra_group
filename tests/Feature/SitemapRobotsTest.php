<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class SitemapRobotsTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
    }

    public function test_sitemap_includes_all_sites_and_content_types(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $content = $response->getContent();

        $this->assertStringContainsString('<urlset', $content);
        $this->assertStringContainsString('/contact', $content);
        $this->assertStringContainsString('/account', $content);
        $this->assertStringContainsString('/homeloan', $content);
        $this->assertStringContainsString('/asset-finance', $content);
        $this->assertStringContainsString('/account/articles/', $content);
        $this->assertStringContainsString('/asset-finance/resources/', $content);
        $this->assertStringContainsString('/account/services', $content);
    }

    public function test_robots_disallows_admin_and_lists_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap:');
    }
}
