<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactStatus;
use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Models\Article;
use App\Models\Contact;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class SiteOverviewController extends Controller
{
    use ManagesAdminSiteContent;

    public function __invoke(): View
    {
        $siteKey = $this->adminSiteKey();

        $stats = [
            'published_articles' => Article::query()->forSite($siteKey)->published()->count(),
            'draft_articles' => Article::query()->forSite($siteKey)->draft()->count(),
            'team_members' => TeamMember::query()->forSite($siteKey)->published()->count(),
            'active_testimonials' => Testimonial::query()->forSite($siteKey)->published()->count(),
            'new_enquiries' => Contact::query()->forSite($siteKey)->where('status', ContactStatus::New)->count(),
            'approved_enquiries' => Contact::query()->forSite($siteKey)->where('status', ContactStatus::Approved)->count(),
            'rejected_enquiries' => Contact::query()->forSite($siteKey)->where('status', ContactStatus::Rejected)->count(),
        ];

        return view('admin.overview.index', $this->adminViewData([
            'stats' => $stats,
            'recentContacts' => Contact::query()
                ->forSite($siteKey)
                ->latest()
                ->limit(6)
                ->get(),
            'recentArticles' => Article::query()
                ->forSite($siteKey)
                ->orderByDesc('updated_at')
                ->limit(6)
                ->get(),
        ]));
    }
}
