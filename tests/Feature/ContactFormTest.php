<?php

namespace Tests\Feature;

use App\Mail\AutoReplyMail;
use App\Mail\ContactFormMail;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();
        Mail::fake();
    }

    public function test_main_site_contact_form_stores_submission_and_sends_mail(): void
    {
        $response = $this->post('/contact', [
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '0400000000',
            'subject' => 'General enquiry',
            'message' => 'I would like more information.',
            'hp_check' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'main-site',
            'email' => 'john@example.com',
            'status' => 'new',
        ]);

        Mail::assertQueued(ContactFormMail::class);
        Mail::assertQueued(AutoReplyMail::class);
    }

    public function test_contact_form_validation_errors_are_returned(): void
    {
        $response = $this->from('/contact')->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => '',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_honeypot_rejects_spam_submissions(): void
    {
        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Spammer',
            'email' => 'spam@example.com',
            'message' => 'Buy now',
            'hp_check' => 'http://spam.test',
        ]);

        $response->assertSessionHasErrors('hp_check');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_account_site_contact_form_works(): void
    {
        $this->post('/account/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'message' => 'Accounting help needed.',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'canberra-account',
            'email' => 'jane@example.com',
        ]);
    }
}
