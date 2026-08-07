<?php

namespace Tests\Feature;

use App\Mail\AutoReplyMail;
use App\Mail\ContactFormMail;
use App\Mail\LeadNotificationMail;
use App\Models\Contact;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class LeadFormTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
        Mail::fake();
    }

    public function test_account_lead_form_stores_submission(): void
    {
        $response = $this->post('/account/lead', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '0400000000',
            'service_type' => 'Tax & Accounting Enquiry',
            'message' => 'I need tax help.',
            'hp_check' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leads', [
            'site_key' => 'canberra-account',
            'service_type' => 'Tax & Accounting Enquiry',
            'email' => 'jane@example.com',
        ]);

        Mail::assertQueued(LeadNotificationMail::class);
        Mail::assertQueued(AutoReplyMail::class);
    }

    public function test_home_loan_apply_form_works(): void
    {
        $this->post('/homeloan/apply', [
            'name' => 'Bob Buyer',
            'email' => 'bob@example.com',
            'phone' => '0400000000',
            'loan_purpose' => 'First home purchase',
            'employment_type' => 'Full-time employed',
            'property_price' => '$600,000',
            'deposit_amount' => '$60,000',
            'message' => 'Looking for pre-approval.',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'site_key' => 'cbr-home-loan',
            'loan_purpose' => 'First home purchase',
            'employment_type' => 'Full-time employed',
        ]);

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'cbr-home-loan',
            'email' => 'bob@example.com',
            'subject' => 'Home Loan Application — First home purchase',
            'status' => 'new',
        ]);

        Mail::assertQueued(ContactFormMail::class);
        Mail::assertQueued(AutoReplyMail::class);
    }

    public function test_home_loan_lead_form_works(): void
    {
        $this->post('/homeloan/lead', [
            'name' => 'Bob Buyer',
            'email' => 'bob@example.com',
            'service_type' => 'Home Loan Enquiry',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'site_key' => 'cbr-home-loan',
            'service_type' => 'Home Loan Enquiry',
        ]);
    }

    public function test_asset_finance_lead_form_works(): void
    {
        $this->post('/asset-finance/lead', [
            'name' => 'Alice Advisor',
            'email' => 'alice@example.com',
            'service_type' => 'Asset Finance Enquiry',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'site_key' => 'cbr-advisory',
            'service_type' => 'Asset Finance Enquiry',
        ]);
    }

    public function test_lead_form_requires_service_type(): void
    {
        $response = $this->from('/account')->post('/account/lead', [
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'hp_check' => '',
        ]);

        $response->assertSessionHasErrors('service_type');
        $this->assertEquals(0, Lead::query()->count());
    }
}
