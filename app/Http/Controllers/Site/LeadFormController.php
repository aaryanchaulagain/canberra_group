<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\StoresLeadSubmission;
use App\Http\Requests\LeadRequest;
use Illuminate\Http\RedirectResponse;

class LeadFormController extends Controller
{
    use LoadsSiteContent, StoresLeadSubmission;

    public function store(LeadRequest $request): RedirectResponse
    {
        return $this->storeLead($request);
    }
}
