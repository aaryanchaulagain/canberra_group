<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Support\SeoMetaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class SeoMetaServiceTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
    }

    public function test_resolves_site_defaults(): void
    {
        $this->get('/');

        $seo = app(SeoMetaService::class)->resolve(Request::create('/'));

        $this->assertStringContainsString('Canberra Financial Group', $seo['title']);
        $this->assertNotEmpty($seo['description']);
        $this->assertSame('index, follow', $seo['robots']);
    }

    public function test_resolves_article_overrides(): void
    {
        $this->get('/account/articles/end-of-financial-year-checklist');

        $article = Article::query()
            ->where('slug', 'end-of-financial-year-checklist')
            ->firstOrFail();

        $seo = app(SeoMetaService::class)->resolve(
            Request::create('/account/articles/end-of-financial-year-checklist'),
            article: $article,
        );

        $this->assertSame($article->title, $seo['title']);
        $this->assertSame('article', $seo['og_type']);
    }
}
