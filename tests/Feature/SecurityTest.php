<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_contact_form_includes_csrf_token(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('name="_token"', false);
    }

    public function test_admin_login_form_includes_csrf_token(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('name="_token"', false);
    }
}
