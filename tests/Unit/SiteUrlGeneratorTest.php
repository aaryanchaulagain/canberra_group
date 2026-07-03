<?php

namespace Tests\Unit;

use App\Enums\SiteKey;
use App\Support\SiteManager;
use App\Support\SiteUrlGenerator;
use Illuminate\Http\Request;
use Tests\TestCase;

class SiteUrlGeneratorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'sites.routing_mode' => 'domain',
            'sites.base_domain' => 'canberragroup.com.au',
            'sites.scheme' => 'https',
            'app.url' => 'https://canberragroup.com.au',
        ]);
    }

    public function test_site_url_resolves_path_prefix_to_subdomain(): void
    {
        $url = app(SiteUrlGenerator::class)->url('account');

        $this->assertSame('https://canberraaccount.canberragroup.com.au/', $url);
    }

    public function test_site_url_resolves_site_key_to_subdomain(): void
    {
        $url = app(SiteUrlGenerator::class)->url('canberra-account');

        $this->assertSame('https://canberraaccount.canberragroup.com.au/', $url);
    }

    public function test_site_route_generates_cross_site_subdomain_url(): void
    {
        $this->app->instance('request', Request::create('https://canberragroup.com.au/', 'GET'));
        app(SiteManager::class)->setCurrent(SiteKey::MainSite);

        $url = app(SiteUrlGenerator::class)->route('home', [], true, SiteKey::CbrHomeLoan);

        $this->assertSame('https://cbrhomeloan.canberragroup.com.au/', $url);
    }

    public function test_site_url_uses_dedicated_apex_when_configured(): void
    {
        config([
            'sites.sites.canberra-account.domain' => 'canberraaccount.com.au',
        ]);

        $url = app(SiteUrlGenerator::class)->url('account');

        $this->assertSame('https://canberraaccount.com.au/', $url);
    }

    public function test_path_mode_generates_prefixed_urls(): void
    {
        config([
            'sites.routing_mode' => 'path',
            'sites.base_domain' => 'localhost',
            'app.url' => 'http://localhost',
        ]);

        $url = app(SiteUrlGenerator::class)->url('account');

        $this->assertSame('/account', parse_url($url, PHP_URL_PATH));
    }
}
