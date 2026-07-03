<?php

namespace App\Http\Controllers\CanberraAccount;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Http\Controllers\Concerns\StoresContactSubmission;
use App\Http\Requests\ContactRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    use LoadsSiteContent, RendersSiteViews, StoresContactSubmission;

    public function create(): View
    {
        return $this->siteView('contact', [
            'settings' => $this->siteSettings(),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        return $this->storeContact($request);
    }
}
