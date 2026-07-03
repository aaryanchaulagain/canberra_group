<?php

namespace App\Http\Controllers\Admin;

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
        $this->ensureBelongsToAdminSite($contact);

        return view('admin.contacts.show', $this->adminViewData([
            'contact' => $contact,
            'statusOptions' => $this->statusOptionsForModule('contacts'),
        ]));
    }

    public function update(ContactUpdateRequest $request, string $siteSlug, Contact $contact): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($contact);

        $previousStatus = $contact->status;

        $contact->update($request->validated());

        $this->notifySubmissionFollowUp($contact, $previousStatus, $contact->status, 'contact');

        return redirect()
            ->to(admin_route('contacts', 'show', ['contact' => $contact->getKey()], $this->adminSiteSlug()))
            ->with('success', __('Contact updated successfully.'));
    }

    public function destroy(string $siteSlug, Contact $contact): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($contact);
        $contact->delete();

        return $this->redirectToAdminModule('contacts', __('Contact deleted successfully.'));
    }
}
