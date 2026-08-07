<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Controllers\Concerns\HandlesAdminUploads;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use HandlesAdminUploads, ManagesAdminSiteContent;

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
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('image'), 'uploads/testimonials')
            );
        }

        Testimonial::query()->create(array_merge($data, [
            'is_featured' => $request->boolean('is_featured'),
            'display_order' => (int) ($data['display_order'] ?? 0),
        ]));

        return $this->redirectToAdminModule('testimonials', __('Testimonial created successfully.'));
    }

    public function edit(string $siteSlug, Testimonial $testimonial): View
    {
        $this->ensureBelongsToAdminSite($testimonial);

        return view('admin.testimonials.edit', $this->adminViewData([
            'testimonial' => $testimonial,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function update(TestimonialRequest $request, string $siteSlug, Testimonial $testimonial): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($testimonial);

        $data = $request->validated();
        unset($data['image']);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);

        if ($request->hasFile('image')) {
            $this->deletePublicUpload($testimonial->image);
            $data['image'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('image'), 'uploads/testimonials')
            );
        }

        $testimonial->update($data);

        return $this->redirectToAdminModule('testimonials', __('Testimonial updated successfully.'));
    }

    public function destroy(string $siteSlug, Testimonial $testimonial): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($testimonial);
        $this->deletePublicUpload($testimonial->image);
        $testimonial->delete();

        return $this->redirectToAdminModule('testimonials', __('Testimonial deleted successfully.'));
    }
}
