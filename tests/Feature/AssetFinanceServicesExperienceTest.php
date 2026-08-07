<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class AssetFinanceServicesExperienceTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
    }

    /**
     * @return list<string>
     */
    protected function serviceSlugs(): array
    {
        return [
            'vehicle-finance',
            'commercial-vehicle-finance',
            'truck-finance',
            'equipment-finance',
            'machinery-finance',
            'construction-equipment-finance',
            'agricultural-equipment-finance',
            'medical-equipment-finance',
            'technology-equipment-finance',
            'asset-refinance',
            'new-used-asset-finance',
        ];
    }

    public function test_all_asset_finance_service_detail_pages_render(): void
    {
        foreach ($this->serviceSlugs() as $slug) {
            $response = $this->get('/asset-finance/services/'.$slug);

            $response->assertOk();
            $response->assertSee('Get a Finance Quote');
            $response->assertSee('What We Can Help Finance');
            $response->assertSee('How It Works');
            $response->assertSee('Ready to Finance Your Next Business Asset?');

            $guide = config('cbr-asset-finance.service_guides.'.$slug);
            $this->assertIsArray($guide);
            $this->assertNotEmpty($guide['hero'] ?? null);
            $response->assertSee($guide['hero']);
        }
    }

    public function test_quote_page_preselects_finance_type_from_service_query(): void
    {
        $response = $this->get('/asset-finance/quote?service=truck-finance&finance_type=Truck%20Finance&asset_type=Truck');

        $response->assertOk();
        $response->assertSee('Truck Finance');
        $response->assertSee('Selected finance type');
        $response->assertSee('value="Truck"', false);
        $response->assertSee('name="finance_type"', false);
    }

    public function test_service_guides_config_covers_nav_slugs(): void
    {
        $guides = config('cbr-asset-finance.service_guides');
        $this->assertIsArray($guides);

        foreach (config('cbr-asset-finance.nav_service_groups') as $group) {
            foreach ($group['items'] as $item) {
                $this->assertArrayHasKey($item['slug'], $guides, 'Missing guide for '.$item['slug']);
                $this->assertArrayHasKey('quote_asset_type', $guides[$item['slug']]);
            }
        }
    }

    public function test_commercial_vehicle_is_in_quote_asset_types(): void
    {
        $this->assertContains('Commercial Vehicle', config('cbr-asset-finance.quote_asset_types'));
    }
}
