<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        $settings = $this->applyListFilters(
            Setting::query()->orderBy('site_key')->orderBy('key'),
            $request,
            ['key', 'value']
        )->paginate(15)->withQueryString();

        return view('admin.settings.index', [
            'settings' => $settings,
            'siteOptions' => $this->siteOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.settings.create', [
            'setting' => new Setting,
            'siteOptions' => $this->siteOptions(),
        ]);
    }

    public function store(SettingRequest $request): RedirectResponse
    {
        Setting::query()->create($request->validated());

        return redirect()->route('admin.settings.index')->with('success', __('Setting created successfully.'));
    }

    public function edit(Setting $setting): View
    {
        return view('admin.settings.edit', [
            'setting' => $setting,
            'siteOptions' => $this->siteOptions(),
        ]);
    }

    public function update(SettingRequest $request, Setting $setting): RedirectResponse
    {
        $setting->update($request->validated());

        return redirect()->route('admin.settings.index')->with('success', __('Setting updated successfully.'));
    }

    public function destroy(Setting $setting): RedirectResponse
    {
        $setting->delete();

        return redirect()->route('admin.settings.index')->with('success', __('Setting deleted successfully.'));
    }
}
