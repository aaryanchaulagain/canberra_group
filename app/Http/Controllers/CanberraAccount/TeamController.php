<?php

namespace App\Http\Controllers\CanberraAccount;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class TeamController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function index(): View
    {
        return $this->siteView('team', [
            'teamMembers' => $this->publishedTeamMembers(),
        ]);
    }

    public function show(string $member): View
    {
        $record = TeamMember::query()
            ->forSite(current_site())
            ->published()
            ->where('slug', $member)
            ->firstOrFail();

        return $this->siteView('team-member', [
            'teamMember' => $record,
        ]);
    }
}
