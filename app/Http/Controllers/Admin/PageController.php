<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    use ManagesAdminSiteContent;

    public function index(Request $request): View
    {
        $pages = $this->applyAdminListFilters(
            Page::query()->orderByDesc('updated_at'),
            $request,
            ['title', 'slug']
        )->paginate(15)->withQueryString();

        return view('admin.pages.index', $this->adminViewData([
            'pages' => $pages,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function create(): View
    {
        return view('admin.pages.create', $this->adminViewData([
            'page' => new Page(['site_key' => $this->adminSiteKey()]),
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function store(PageRequest $request): RedirectResponse
    {
        Page::query()->create($request->validated());

        return $this->redirectToAdminModule('pages', __('Page created successfully.'));
    }

    public function edit(string $siteSlug, Page $page): View
    {
        $this->ensureBelongsToAdminSite($page);

        return view('admin.pages.edit', $this->adminViewData([
            'page' => $page,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function update(PageRequest $request, string $siteSlug, Page $page): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($page);
        $page->update($request->validated());

        return $this->redirectToAdminModule('pages', __('Page updated successfully.'));
    }

    public function destroy(string $siteSlug, Page $page): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($page);
        $page->delete();

        return $this->redirectToAdminModule('pages', __('Page deleted successfully.'));
    }
}
