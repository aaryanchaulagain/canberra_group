<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class SeoMetaTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
    }

    public function test_contact_page_has_canonical_tag(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="', false)
            ->assertSee('/contact', false);
    }

    public function test_article_page_has_seo_meta_and_canonical(): void
    {
        $this->get('/account/insights/end-of-financial-year-checklist')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="', false)
            ->assertSee('end-of-financial-year-checklist', false)
            ->assertSee('End of Financial Year Checklist for Small Business', false);
    }

    public function test_blog_page_has_open_graph_tags(): void
    {
        $this->get('/asset-finance/resources/what-is-asset-finance')
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('name="twitter:card"', false);
    }

    public function test_home_page_has_meta_description(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<meta name="description"', false);
    }
}
