<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

/**
 * Boots with domain + dual path registration (mirrors local .env with SITE_ROUTING_MODE=domain).
 */
class DomainDualPathRoutingTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    /** @var array<string, string|null> */
    protected array $previousEnv = [];

    protected function setUp(): void
    {
        $this->forceEnv([
            'SITE_ROUTING_MODE' => 'domain',
            'SITE_LOCAL_PATH_LINKS' => 'true',
            'SITE_BASE_DOMAIN' => 'canberragroup.test',
            'SITE_SCHEME' => 'http',
        ]);

        parent::setUp();
        $this->seedApplication();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->restoreEnv();
    }

    public function test_dual_path_and_domain_route_names_both_exist(): void
    {
        $this->assertTrue(Route::has('cbr-advisory.home'));
        $this->assertTrue(Route::has('cbr-advisory.path.home'));
        $this->assertTrue(Route::has('cbr-home-loan.path.about'));
        $this->assertTrue(Route::has('canberra-account.path.contact'));
    }

    public function test_path_urls_work_on_loopback_host(): void
    {
        $this->get('http://127.0.0.1/asset-finance')->assertOk();
        $this->get('http://127.0.0.1/asset-finance/about')->assertOk();
        $this->get('http://127.0.0.1/homeloan')->assertOk();
        $this->get('http://127.0.0.1/account')->assertOk();
    }

    public function test_domain_host_serves_subsite_roots(): void
    {
        $this->get('http://assetfinance.canberragroup.test/')->assertOk();
        $this->get('http://assetfinance.canberragroup.test/about')->assertOk();
        $this->get('http://cbrhomeloan.canberragroup.test/about')->assertOk();
        $this->get('http://canberraaccount.canberragroup.test/about')->assertOk();
    }

    public function test_site_route_helper_emits_path_links_on_loopback(): void
    {
        $this->get('http://127.0.0.1/asset-finance')->assertOk();

        $url = site_route('about', absolute: false);
        $this->assertStringContainsString('asset-finance/about', $url);
    }

    /**
     * @param  array<string, string>  $values
     */
    protected function forceEnv(array $values): void
    {
        foreach ($values as $key => $value) {
            $this->previousEnv[$key] = $_ENV[$key] ?? null;
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }

    protected function restoreEnv(): void
    {
        foreach ($this->previousEnv as $key => $value) {
            if ($value === null) {
                putenv($key);
                unset($_ENV[$key], $_SERVER[$key]);

                continue;
            }

            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        $this->previousEnv = [];
    }
}
