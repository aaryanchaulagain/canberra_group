<?php

namespace Tests\Feature;

use App\Enums\SiteKey;
use App\Support\SiteUrlGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class PublicNavigationAuditTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
    }

    public function test_asset_finance_core_pages_return_ok(): void
    {
        foreach ([
            '/asset-finance',
            '/asset-finance/about',
            '/asset-finance/services',
            '/asset-finance/industries',
            '/asset-finance/why-choose-us',
            '/asset-finance/resources',
            '/asset-finance/contact',
            '/asset-finance/quote',
            '/asset-finance/team',
            '/asset-finance/privacy-policy',
            '/asset-finance/terms',
            '/asset-finance/disclaimer',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_asset_finance_service_detail_pages_return_ok(): void
    {
        $slugs = collect(config('cbr-asset-finance.nav_service_groups', []))
            ->flatMap(fn (array $group) => collect($group['items'] ?? [])->pluck('slug'))
            ->push('business-asset-finance')
            ->unique()
            ->all();

        foreach ($slugs as $slug) {
            $this->get('/asset-finance/services/'.$slug)->assertOk();
        }
    }

    public function test_home_loan_core_and_service_pages_return_ok(): void
    {
        foreach ([
            '/homeloan',
            '/homeloan/about',
            '/homeloan/services',
            '/homeloan/services/first-home-buyer-loans',
            '/homeloan/services/refinancing',
            '/homeloan/services/investment-property-loans',
            '/homeloan/services/construction-loans',
            '/homeloan/services/self-employed-home-loans',
            '/homeloan/services/low-deposit-home-loans',
            '/homeloan/services/debt-consolidation',
            '/homeloan/calculators',
            '/homeloan/calculators/borrowing-power',
            '/homeloan/calculators/loan-repayment',
            '/homeloan/calculators/refinance-savings',
            '/homeloan/blogs',
            '/homeloan/faqs',
            '/homeloan/contact',
            '/homeloan/privacy-policy',
            '/homeloan/terms',
            '/homeloan/credit-guide',
            '/homeloan/complaints',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_canberra_accounts_core_and_service_pages_return_ok(): void
    {
        foreach ([
            '/account',
            '/account/about',
            '/account/services',
            '/account/services/taxation-advisory-compliance',
            '/account/services/self-managed-super-funds-smsf',
            '/account/services/business-advisory-growth-strategy',
            '/account/services/accounting-financial-reporting',
            '/account/services/business-structuring-asset-protection',
            '/account/services/tax-planning-wealth-strategies',
            '/account/team',
            '/account/insights',
            '/account/companies',
            '/account/tax-return-form',
            '/account/business-form',
            '/account/contact',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_main_site_and_business_card_destinations_return_ok(): void
    {
        $this->get('/')->assertOk()->assertSee('CBR Asset Finance');
        $this->get('/contact')->assertOk();
        $this->get('/account')->assertOk();
        $this->get('/homeloan')->assertOk();
        $this->get('/asset-finance')->assertOk();
    }

    public function test_legacy_advisory_paths_redirect_to_asset_finance(): void
    {
        $this->get('/advisory')->assertRedirect('/asset-finance');
        $this->get('/advisory/about')->assertRedirect('/asset-finance/about');
        $this->get('/advisory/services/vehicle-finance')->assertRedirect('/asset-finance/services/vehicle-finance');
    }

    public function test_asset_finance_homepage_contains_working_nav_targets(): void
    {
        $html = $this->get('/asset-finance')->assertOk()->getContent();

        foreach ([
            '/asset-finance/about',
            '/asset-finance/services',
            '/asset-finance/industries',
            '/asset-finance/why-choose-us',
            '/asset-finance/resources',
            '/asset-finance/contact',
            '/asset-finance/quote',
            '/asset-finance/services/vehicle-finance',
            '/asset-finance/services/truck-finance',
            '/asset-finance/services/equipment-finance',
        ] as $path) {
            $this->assertStringContainsString($path, $html, "Missing nav/CTA href for {$path}");
        }
    }

    public function test_home_loan_homepage_contains_working_nav_targets(): void
    {
        $html = $this->get('/homeloan')->assertOk()->getContent();

        foreach ([
            '/homeloan/about',
            '/homeloan/services',
            '/homeloan/services/first-home-buyer-loans',
            '/homeloan/calculators',
            '/homeloan/blogs',
            '/homeloan/faqs',
            '/homeloan/contact',
        ] as $path) {
            $this->assertStringContainsString($path, $html, "Missing Home Loan href for {$path}");
        }
    }

    public function test_path_variant_route_name_helper(): void
    {
        $generator = app(SiteUrlGenerator::class);

        $this->assertSame(
            'cbr-advisory.path.about',
            $generator->pathVariantRouteName('cbr-advisory.about')
        );
    }
}
