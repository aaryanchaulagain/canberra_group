<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use ManagesAdminSiteContent;

    public function index(Request $request): View
    {
        $testimonials = $this->applyAdminListFilters(
            Testimonial::query()->latest(),
            $request,
            ['name', 'company']
        )->paginate(15)->withQueryString();

        return view('admin.testimonials.index', $this->adminViewData([
            'testimonials' => $testimonials,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function create(): View
    {
        return view('admin.testimonials.create', $this->adminViewData([
            'testimonial' => new Testimonial(['site_key' => $this->adminSiteKey()]),
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        Testimonial::query()->create($request->validated());

        return $this->redirectToAdminModule('testimonials', __('Testimonial created successfully.'));
    }

    public function edit(Testimonial $testimonial): View
    {
        $this->ensureBelongsToAdminSite($testimonial);

        return view('admin.testimonials.edit', $this->adminViewData([
            'testimonial' => $testimonial,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($testimonial);
        $testimonial->update($request->validated());

        return $this->redirectToAdminModule('testimonials', __('Testimonial updated successfully.'));
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($testimonial);
        $testimonial->delete();

        return $this->redirectToAdminModule('testimonials', __('Testimonial deleted successfully.'));
    }
}
