<?php

namespace Tests\Feature;

use App\Enums\ContactStatus;
use App\Mail\AutoReplyMail;
use App\Mail\ContactFormMail;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\SeedsApplication;
use Tests\TestCase;

class SiteAwareContactMailTest extends TestCase
{
    use RefreshDatabase, SeedsApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedApplication();

        config([
            'notifications.contact_email_override' => null,
            'notifications.force_contact_email_override' => false,
            'notifications.cc_admin_on_enquiries' => false,
            'notifications.admin_email' => 'admin@canberra.test',
            'sites.sites.canberra-account.owner_notification_email' => 'subash@canberraaccounts.com.au',
            'sites.sites.cbr-home-loan.owner_notification_email' => 'admin@cbrhomeloans.com.au',
            'sites.sites.cbr-advisory.owner_notification_email' => 'admin@cbrhomeloans.com.au',
        ]);
    }

    public function test_canberra_accounts_routes_notification_to_accounts_owner_only(): void
    {
        Mail::fake();

        $this->post('/account/contact', [
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '0400000001',
            'message' => 'Need accounting support',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'canberra-account',
            'email' => 'john@example.com',
            'notification_status' => 'sent',
            'notification_recipient' => 'subash@canberraaccounts.com.au',
        ]);

        Mail::assertQueued(ContactFormMail::class, function (ContactFormMail $mail): bool {
            return $mail->hasTo('subash@canberraaccounts.com.au')
                && str_contains($mail->envelope()->subject, 'Canberra Accountants')
                && str_contains($mail->envelope()->subject, 'John Smith');
        });

        Mail::assertNotQueued(ContactFormMail::class, function (ContactFormMail $mail): bool {
            return $mail->hasTo('admin@cbrhomeloans.com.au');
        });
    }

    public function test_home_loan_routes_notification_with_home_loan_subject(): void
    {
        Mail::fake();

        $this->post('/homeloan/contact', [
            'name' => 'Jane Loan',
            'email' => 'jane@example.com',
            'message' => 'Looking to refinance',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'cbr-home-loan',
            'email' => 'jane@example.com',
            'notification_recipient' => 'admin@cbrhomeloans.com.au',
        ]);

        Mail::assertQueued(ContactFormMail::class, function (ContactFormMail $mail): bool {
            return $mail->hasTo('admin@cbrhomeloans.com.au')
                && str_contains($mail->envelope()->subject, 'CBR Home Loan')
                && str_contains($mail->envelope()->subject, 'Jane Loan');
        });
    }

    public function test_asset_finance_routes_notification_with_asset_finance_subject(): void
    {
        Mail::fake();

        $this->post('/asset-finance/contact', [
            'first_name' => 'Alex',
            'last_name' => 'Asset',
            'email' => 'alex@example.com',
            'phone' => '0400555666',
            'asset_type' => 'Machinery',
            'message' => 'Need equipment finance',
            'privacy_consent' => '1',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'cbr-advisory',
            'email' => 'alex@example.com',
            'notification_recipient' => 'admin@cbrhomeloans.com.au',
        ]);

        Mail::assertQueued(ContactFormMail::class, function (ContactFormMail $mail): bool {
            return $mail->hasTo('admin@cbrhomeloans.com.au')
                && str_contains($mail->envelope()->subject, 'CBR Asset Finance')
                && str_contains($mail->envelope()->subject, 'Alex Asset');
        });
    }

    public function test_client_supplied_owner_email_is_ignored(): void
    {
        Mail::fake();

        $this->post('/account/contact', [
            'name' => 'Malicious User',
            'email' => 'victim@example.com',
            'message' => 'Please help',
            'owner_email' => 'attacker@example.com',
            'recipient_email' => 'attacker@example.com',
            'notification_email' => 'attacker@example.com',
            'hp_check' => '',
        ])->assertRedirect();

        Mail::assertQueued(ContactFormMail::class, function (ContactFormMail $mail): bool {
            return $mail->hasTo('subash@canberraaccounts.com.au')
                && ! $mail->hasTo('attacker@example.com');
        });

        Mail::assertNotQueued(ContactFormMail::class, function (ContactFormMail $mail): bool {
            return $mail->hasTo('attacker@example.com');
        });
    }

    public function test_enquiry_is_saved_when_owner_mail_fails(): void
    {
        Mail::shouldReceive('to')->andReturnSelf();
        Mail::shouldReceive('send')->andThrow(new \RuntimeException('SMTP unavailable'));

        $this->post('/homeloan/contact', [
            'name' => 'Persisted Enquiry',
            'email' => 'persist@example.com',
            'message' => 'Still save me',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'site_key' => 'cbr-home-loan',
            'email' => 'persist@example.com',
            'notification_status' => 'failed',
        ]);
    }

    public function test_admin_contacts_show_website_and_filter_by_site(): void
    {
        $admin = User::query()->where('email', 'admin@canberra.test')->firstOrFail();

        Contact::query()->create([
            'site_key' => 'canberra-account',
            'source_host' => 'canberraaccounts.com.au',
            'name' => 'Accounts Customer',
            'email' => 'accounts@example.com',
            'phone' => '0400111222',
            'subject' => 'Tax help',
            'message' => 'Hello',
            'status' => ContactStatus::New,
            'notification_recipient' => 'subash@canberraaccounts.com.au',
            'notification_status' => 'sent',
        ]);

        Contact::query()->create([
            'site_key' => 'cbr-advisory',
            'source_host' => 'assetfinance.example.com.au',
            'name' => 'Asset Customer',
            'email' => 'asset@example.com',
            'phone' => '0400333444',
            'subject' => 'Machinery',
            'message' => 'Finance please',
            'status' => ContactStatus::New,
            'notification_recipient' => 'admin@cbrhomeloans.com.au',
            'notification_status' => 'sent',
        ]);

        $this->actingAs($admin)
            ->get('/admin/canberra-account/contacts?site_key=')
            ->assertOk()
            ->assertSee('Accounts Customer')
            ->assertSee('Asset Customer')
            ->assertSee('Canberra Accountants')
            ->assertSee('CBR Asset Finance')
            ->assertSee('All Websites');

        $this->actingAs($admin)
            ->get('/admin/canberra-account/contacts?site_key=cbr-advisory')
            ->assertOk()
            ->assertSee('Asset Customer')
            ->assertDontSee('Accounts Customer');

        $contact = Contact::query()->where('email', 'asset@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->get("/admin/cbr-advisory/contacts/{$contact->id}")
            ->assertOk()
            ->assertSee('Source Website')
            ->assertSee('CBR Asset Finance')
            ->assertSee('assetfinance.example.com.au')
            ->assertSee('admin@cbrhomeloans.com.au');
    }

    public function test_client_supplied_site_key_is_ignored(): void
    {
        Mail::fake();

        $this->post('/account/contact', [
            'name' => 'Wrong Site Attempt',
            'email' => 'wrongsite@example.com',
            'message' => 'Should stay on accounts',
            'site_key' => 'cbr-home-loan',
            'hp_check' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'email' => 'wrongsite@example.com',
            'site_key' => 'canberra-account',
        ]);

        Mail::assertQueued(ContactFormMail::class, function (ContactFormMail $mail): bool {
            return $mail->hasTo('subash@canberraaccounts.com.au');
        });
    }

    public function test_auto_reply_still_queued_for_visitor(): void
    {
        Mail::fake();

        $this->post('/account/contact', [
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'message' => 'Hi',
            'hp_check' => '',
        ])->assertRedirect();

        Mail::assertQueued(AutoReplyMail::class);
    }
}
