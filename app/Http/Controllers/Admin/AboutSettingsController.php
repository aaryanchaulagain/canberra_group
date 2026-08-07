<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Controllers\Concerns\HandlesAdminUploads;
use App\Http\Requests\Admin\AboutSettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AboutSettingsController extends Controller
{
    use HandlesAdminUploads, ManagesAdminSiteContent;

    /**
     * @var list<string>
     */
    protected array $textKeys = [
        'ceo_name',
        'ceo_title',
        'ceo_company_label',
        'ceo_quote',
        'ceo_bio',
        'ceo_signature_text',
        'about_hero_eyebrow',
        'about_hero_title',
        'about_hero_description',
        'about_approach_title',
        'about_approach_content',
        'about_commitment_title',
        'about_commitment_content',
    ];

    public function edit(): View
    {
        $settings = Setting::query()
            ->where('site_key', $this->adminSiteKey())
            ->whereIn('key', array_merge($this->textKeys, ['ceo_image']))
            ->pluck('value', 'key');

        return view('admin.about.edit', $this->adminViewData([
            'settings' => $settings,
            'defaults' => config('cbr-asset-finance.ceo', []),
        ]));
    }

    public function update(AboutSettingsRequest $request): RedirectResponse
    {
        $siteKey = $this->adminSiteKey();
        $data = $request->validated();

        DB::transaction(function () use ($siteKey, $data, $request): void {
            foreach ($this->textKeys as $key) {
                if (! array_key_exists($key, $data)) {
                    continue;
                }

                $this->upsertSetting($siteKey, $key, $data[$key] ?? null);
            }

            if ($request->boolean('remove_ceo_image')) {
                $existing = Setting::query()->where('site_key', $siteKey)->where('key', 'ceo_image')->value('value');
                $this->deletePublicUpload($existing);
                $this->upsertSetting($siteKey, 'ceo_image', null);
            } elseif ($request->hasFile('ceo_image')) {
                $existing = Setting::query()->where('site_key', $siteKey)->where('key', 'ceo_image')->value('value');
                $path = $this->publicAssetPath(
                    $this->storePublicUpload($request->file('ceo_image'), 'uploads/asset-finance/leadership')
                );
                $this->upsertSetting($siteKey, 'ceo_image', $path);
                $this->deletePublicUpload($existing);
            }
        });

        return back()->with('success', __('About & CEO profile updated successfully.'));
    }

    protected function upsertSetting(string $siteKey, string $key, ?string $value): void
    {
        Setting::query()->updateOrCreate(
            ['site_key' => $siteKey, 'key' => $key],
            ['value' => $value]
        );
    }
}
