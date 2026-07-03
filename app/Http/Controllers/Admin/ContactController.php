<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactStatus;
use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Requests\Admin\ContactUpdateRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    use ManagesAdminSiteContent;

    public function index(Request $request): View
    {
        $contacts = $this->applyAdminListFilters(
            Contact::query()->latest(),
            $request,
            ['name', 'email', 'subject']
        )->paginate(15)->withQueryString();

        return view('admin.contacts.index', $this->adminViewData([
            'contacts' => $contacts,
            'statusOptions' => $this->statusOptionsForModule('contacts'),
        ]));
    }

    public function show(string $siteSlug, Contact $contact): View
    {
        $contact = $this->findSiteContact($contact);

        return view('admin.contacts.show', $this->adminViewData([
            'contact' => $contact,
            'statusOptions' => $this->statusOptionsForModule('contacts'),
        ]));
    }

    public function update(ContactUpdateRequest $request, string $siteSlug, Contact $contact): RedirectResponse
    {
        $contact = $this->findSiteContact($contact);

        $previousStatus = $contact->status;

        $contact->update([
            'status' => $request->validated('status'),
        ]);

        $contact->refresh();

        $this->notifySubmissionFollowUp($contact, $previousStatus, $contact->status, 'contact');

        $message = match ($contact->status) {
            ContactStatus::Approved => __('Only this :site enquiry was approved. The user has been notified by email.', [
                'site' => admin_site_name($siteSlug),
            ]),
            ContactStatus::Rejected => __('Only this :site enquiry was rejected. The user has been notified by email.', [
                'site' => admin_site_name($siteSlug),
            ]),
            default => __('Contact updated successfully.'),
        };

        return back()->with('success', $message);
    }

    public function destroy(string $siteSlug, Contact $contact): RedirectResponse
    {
        $contact = $this->findSiteContact($contact);
        $contact->delete();

        return $this->redirectToAdminModule('contacts', __('Contact deleted successfully.'));
    }

    protected function findSiteContact(Contact $contact): Contact
    {
        return Contact::query()
            ->where('site_key', $this->adminSiteKey())
            ->whereKey($contact->getKey())
            ->firstOrFail();
    }
}
