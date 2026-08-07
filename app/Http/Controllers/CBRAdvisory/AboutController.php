<?php

namespace App\Http\Controllers\CBRAdvisory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function __invoke(): View
    {
        $settings = $this->siteSettings();
        $configCeo = config('cbr-asset-finance.ceo', []);

        $ceoName = filled($settings->get('ceo_name')) ? $settings->get('ceo_name') : ($configCeo['name'] ?? null);
        $ceoImagePath = $settings->get('ceo_image') ?: ($configCeo['image'] ?? null);
        $ceoImageUrl = null;

        if (is_string($ceoImagePath) && $ceoImagePath !== '') {
            if (str_starts_with($ceoImagePath, 'storage/') || str_starts_with($ceoImagePath, 'http')) {
                $ceoImageUrl = public_upload_url($ceoImagePath);
            } elseif (is_file(public_path($ceoImagePath))) {
                $ceoImageUrl = asset($ceoImagePath);
            }
        }

        $ceo = [
            'name' => $ceoName,
            'title' => $settings->get('ceo_title') ?: ($configCeo['title'] ?? 'Chief Executive Officer'),
            'company' => $settings->get('ceo_company_label') ?: 'CBR Asset Finance',
            'quote' => $settings->get('ceo_quote') ?: ($configCeo['quote'] ?? ''),
            'bio' => $settings->get('ceo_bio'),
            'signature' => $settings->get('ceo_signature_text'),
            'image_url' => $ceoImageUrl,
        ];

        return $this->siteView('about', [
            'ceo' => $ceo,
            'aboutContent' => [
                'hero_eyebrow' => $settings->get('about_hero_eyebrow'),
                'hero_title' => $settings->get('about_hero_title'),
                'hero_description' => $settings->get('about_hero_description'),
                'approach_title' => $settings->get('about_approach_title'),
                'approach_content' => $settings->get('about_approach_content'),
                'commitment_title' => $settings->get('about_commitment_title'),
                'commitment_content' => $settings->get('about_commitment_content'),
            ],
            'teamMembers' => $this->publishedTeamMembers(),
            'industries' => config('cbr-asset-finance.industries', []),
            'whyChoose' => config('cbr-asset-finance.why_choose', []),
            'processSteps' => [
                [
                    'step' => '01',
                    'title' => 'Tell Us What You Need',
                    'text' => 'Start by telling us about the vehicle, machinery or equipment you\'re considering and what you need it for.',
                ],
                [
                    'step' => '02',
                    'title' => 'We Understand Your Requirements',
                    'text' => 'We discuss your circumstances, the asset and your objectives to better understand your finance enquiry.',
                ],
                [
                    'step' => '03',
                    'title' => 'Explore Finance Options',
                    'text' => 'Depending on your eligibility, circumstances and the asset, we help you explore relevant finance structures and available options.',
                ],
                [
                    'step' => '04',
                    'title' => 'Understand Your Options',
                    'text' => 'We explain relevant terms and important considerations clearly, helping you make an informed decision.',
                ],
                [
                    'step' => '05',
                    'title' => 'Move Forward',
                    'text' => 'Once your selected finance arrangement has been approved and the required documentation completed, you can move forward with acquiring your asset.',
                ],
            ],
        ]);
    }
}
