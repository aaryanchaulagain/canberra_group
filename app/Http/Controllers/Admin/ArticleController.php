<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Controllers\Concerns\HandlesAdminUploads;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    use HandlesAdminUploads, ManagesAdminSiteContent;

    public function index(Request $request): View
    {
        $articles = $this->applyAdminListFilters(
            Article::query()->orderByDesc('published_at'),
            $request,
            ['title', 'slug']
        )->paginate(15)->withQueryString();

        return view('admin.articles.index', $this->adminViewData([
            'articles' => $articles,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function create(): View
    {
        return view('admin.articles.create', $this->adminViewData([
            'article' => new Article(['site_key' => $this->adminSiteKey()]),
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['content'] = $this->sanitizeArticleHtml($data['content'] ?? null);

        if ($request->hasFile('image')) {
            $data['image'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('image'), 'uploads/articles')
            );
        }

        Article::query()->create($data);

        return $this->redirectToAdminModule('insights', __('Article created successfully.'));
    }

    public function edit(string $siteSlug, Article $insight): View
    {
        $this->ensureBelongsToAdminSite($insight);

        return view('admin.articles.edit', $this->adminViewData([
            'article' => $insight,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function update(ArticleRequest $request, string $siteSlug, Article $insight): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($insight);

        $data = $request->validated();
        unset($data['image']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['content'] = $this->sanitizeArticleHtml($data['content'] ?? null);

        if ($request->hasFile('image')) {
            $this->deletePublicUpload($insight->image);
            $data['image'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('image'), 'uploads/articles')
            );
        }

        $insight->update($data);

        return $this->redirectToAdminModule('insights', __('Article updated successfully.'));
    }

    public function destroy(string $siteSlug, Article $insight): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($insight);
        $this->deletePublicUpload($insight->image);
        $insight->delete();

        return $this->redirectToAdminModule('insights', __('Article deleted successfully.'));
    }

    protected function sanitizeArticleHtml(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return $html;
        }

        return strip_tags($html, '<p><br><h2><h3><strong><b><em><i><ul><ol><li><a><blockquote>');
    }
}
