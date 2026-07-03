<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LeadStatus;
use App\Http\Requests\Admin\LeadUpdateRequest;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $leads = $this->applyListFilters(
            Lead::query()->latest(),
            $request,
            ['name', 'email', 'service_type']
        )->paginate(15)->withQueryString();

        return view('admin.leads.index', [
            'leads' => $leads,
            'siteOptions' => $this->siteOptions(),
            'statusOptions' => LeadStatus::cases(),
        ]);
    }

    public function show(Lead $lead): View
    {
        return view('admin.leads.show', [
            'lead' => $lead,
            'statusOptions' => LeadStatus::cases(),
        ]);
    }

    public function update(LeadUpdateRequest $request, Lead $lead): RedirectResponse
    {
        $previousStatus = $lead->status;

        $lead->update($request->validated());

        $this->notifySubmissionFollowUp($lead, $previousStatus, $lead->status, 'lead');

        $message = match ($lead->status) {
            LeadStatus::Approved => __('Lead approved. The user has been notified by email.'),
            LeadStatus::Rejected => __('Lead rejected. The user has been notified by email.'),
            default => __('Lead updated successfully.'),
        };

        return back()->with('success', $message);
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('success', __('Lead deleted successfully.'));
    }
}
