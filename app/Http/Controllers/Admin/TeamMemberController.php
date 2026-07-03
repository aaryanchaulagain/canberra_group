<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Controllers\Concerns\HandlesAdminUploads;
use App\Http\Requests\Admin\TeamMemberRequest;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    use HandlesAdminUploads, ManagesAdminSiteContent;

    public function index(Request $request): View
    {
        $teamMembers = $this->applyAdminListFilters(
            TeamMember::query()->orderBy('display_order'),
            $request,
            ['name', 'slug', 'position']
        )->paginate(15)->withQueryString();

        return view('admin.team-members.index', $this->adminViewData([
            'teamMembers' => $teamMembers,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function create(): View
    {
        return view('admin.team-members.create', $this->adminViewData([
            'teamMember' => new TeamMember(['site_key' => $this->adminSiteKey()]),
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function store(TeamMemberRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('image'), 'uploads/team')
            );
        }

        TeamMember::query()->create($data);

        return $this->redirectToAdminModule('team', __('Team member created successfully.'));
    }

    public function edit(string $siteSlug, TeamMember $teamMember): View
    {
        $this->ensureBelongsToAdminSite($teamMember);

        return view('admin.team-members.edit', $this->adminViewData([
            'teamMember' => $teamMember,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function update(TeamMemberRequest $request, string $siteSlug, TeamMember $teamMember): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($teamMember);

        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $this->deletePublicUpload($teamMember->image);
            $data['image'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('image'), 'uploads/team')
            );
        }

        $teamMember->update($data);

        return $this->redirectToAdminModule('team', __('Team member updated successfully.'));
    }

    public function destroy(string $siteSlug, TeamMember $teamMember): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($teamMember);
        $this->deletePublicUpload($teamMember->image);
        $teamMember->delete();

        return $this->redirectToAdminModule('team', __('Team member deleted successfully.'));
    }
}
