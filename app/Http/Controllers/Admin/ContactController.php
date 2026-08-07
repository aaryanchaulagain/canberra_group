<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactStatus;
use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Requests\Admin\ContactUpdateRequest;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    use ManagesAdminSiteContent;

    public function index(Request $request): View
    {
        $contacts = $this->applyContactListFilters(
            Contact::query()->with('site')->latest(),
            $request,
            ['name', 'email', 'subject', 'phone']
        )->paginate(15)->withQueryString();

        return view('admin.contacts.index', $this->adminViewData([
            'contacts' => $contacts,
            'siteOptions' => $this->siteOptions(),
            'statusOptions' => $this->statusOptionsForModule('contacts'),
        ]));
    }

    public function show(string $siteSlug, Contact $contact): View
    {
        $contact = $this->findSiteContact($contact);
        $contact->loadMissing('site');

        return view('admin.contacts.show', $this->adminViewData([
            'contact' => $contact,
            'statusOptions' => $this->statusOptionsForModule('contacts'),
        ]));
    }

    public function update(ContactUpdateRequest $request, string $siteSlug, Contact $contact): RedirectResponse
    {
        $contact = $this->findSiteContact($contact);

        $previousStatus = $contact->status;
        $status = ContactStatus::from($request->validated('status'));

        $payload = [
            'status' => $status,
            'admin_notes' => $request->validated('admin_notes') ?? $contact->admin_notes,
        ];

        if (in_array($status, [ContactStatus::Approved, ContactStatus::Rejected], true)) {
            $payload['reviewed_by'] = $request->user()?->id;
            $payload['reviewed_at'] = now();
        }

        $contact->update($payload);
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

    /**
     * @param  array<int, string>  $searchColumns
     */
    protected function applyContactListFilters(Builder $query, Request $request, array $searchColumns = ['title']): Builder
    {
        if ($request->has('site_key')) {
            if ($request->filled('site_key')) {
                $query->where('site_key', $request->string('site_key')->toString());
            }
        } else {
            $query->where('site_key', $this->adminSiteKey());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function (Builder $builder) use ($searchColumns, $search): void {
                foreach ($searchColumns as $column) {
                    $builder->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        return $query;
    }

    protected function findSiteContact(Contact $contact): Contact
    {
        return Contact::query()
            ->where('site_key', $contact->site_key)
            ->whereKey($contact->getKey())
            ->firstOrFail();
    }
}
