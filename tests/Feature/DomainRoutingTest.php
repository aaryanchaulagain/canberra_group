<?php

namespace Tests\Feature;

use App\Enums\SiteKey;
use App\Support\SiteManager;
use Illuminate\Http\Request;
use Tests\TestCase;

class DomainRoutingTest extends TestCase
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

    public function test_subdomain_host_resolves_correct_site(): void
    {
        $manager = app(SiteManager::class);

        $request = Request::create('https://canberraaccount.canberragroup.com.au/', 'GET');
        $site = $manager->resolveFromRequest($request);

        $this->assertSame(SiteKey::CanberraAccount, $site);
    }

    public function test_main_apex_resolves_main_site(): void
    {
        $manager = app(SiteManager::class);

        $request = Request::create('https://canberragroup.com.au/', 'GET');
        $site = $manager->resolveFromRequest($request);

        $this->assertSame(SiteKey::MainSite, $site);
    }

    public function test_localhost_subdomain_resolves_site(): void
    {
        config(['sites.base_domain' => 'localhost']);

        $manager = app(SiteManager::class);
        $request = Request::create('http://canberraaccount.localhost/', 'GET');

        $this->assertSame(
            SiteKey::CanberraAccount,
            $manager->resolveFromRequest($request),
        );
    }

    public function test_site_identifier_resolves_path_prefix_and_subdomain(): void
    {
        $manager = app(SiteManager::class);

        $this->assertSame(SiteKey::CanberraAccount, $manager->resolveSiteIdentifier('account'));
        $this->assertSame(SiteKey::CbrHomeLoan, $manager->resolveSiteIdentifier('cbrhomeloan'));
        $this->assertSame(SiteKey::CbrAdvisory, $manager->resolveSiteIdentifier('cbr-advisory'));
        $this->assertSame(SiteKey::CbrAdvisory, $manager->resolveSiteIdentifier('asset-finance'));
        $this->assertSame(SiteKey::CbrAdvisory, $manager->resolveSiteIdentifier('assetfinance'));
    }
}
