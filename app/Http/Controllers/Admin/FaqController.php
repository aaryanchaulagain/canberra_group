<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    use ManagesAdminSiteContent;

    public function index(Request $request): View
    {
        $faqs = $this->applyAdminListFilters(
            Faq::query()->orderBy('display_order'),
            $request,
            ['question']
        )->paginate(15)->withQueryString();

        return view('admin.faqs.index', $this->adminViewData([
            'faqs' => $faqs,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function create(): View
    {
        return view('admin.faqs.create', $this->adminViewData([
            'faq' => new Faq(['site_key' => $this->adminSiteKey()]),
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        Faq::query()->create($request->validated());

        return $this->redirectToAdminModule('faqs', __('FAQ created successfully.'));
    }

    public function edit(string $siteSlug, Faq $faq): View
    {
        $this->ensureBelongsToAdminSite($faq);

        return view('admin.faqs.edit', $this->adminViewData([
            'faq' => $faq,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function update(FaqRequest $request, string $siteSlug, Faq $faq): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($faq);
        $faq->update($request->validated());

        return $this->redirectToAdminModule('faqs', __('FAQ updated successfully.'));
    }

    public function destroy(string $siteSlug, Faq $faq): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($faq);
        $faq->delete();

        return $this->redirectToAdminModule('faqs', __('FAQ deleted successfully.'));
    }
}
