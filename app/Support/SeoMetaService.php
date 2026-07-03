<?php

namespace App\Support;

use App\Models\Article;
use App\Models\Page;
use Illuminate\Http\Request;

class SeoMetaService
{
    /**
     * @return array{
     *     title: string,
     *     description: string,
     *     canonical: string,
     *     og_image: string,
     *     og_type: string,
     *     robots: string
     * }
     */
    public function resolve(
        Request $request,
        string $pageTitle = '',
        string $metaTitle = '',
        string $metaDescription = '',
        string $canonical = '',
        string $ogImage = '',
        string $ogType = '',
        string $robots = '',
        ?Article $article = null,
        ?Page $page = null,
    ): array {
        if ($article instanceof Article) {
            $pageTitle = $pageTitle !== '' ? $pageTitle : $article->title;
            $metaTitle = $metaTitle !== '' ? $metaTitle : ($article->meta_title ?? $article->title);
            $metaDescription = $metaDescription !== '' ? $metaDescription : ($article->meta_description ?? $article->excerpt ?? '');
            $ogType = $ogType !== '' ? $ogType : 'article';

            if ($ogImage === '' && $article->image) {
                $ogImage = asset($article->image);
            }
        }

        if ($page instanceof Page) {
            $pageTitle = $pageTitle !== '' ? $pageTitle : $page->title;
            $metaTitle = $metaTitle !== '' ? $metaTitle : ($page->meta_title ?? $page->title);
            $metaDescription = $metaDescription !== '' ? $metaDescription : ($page->meta_description ?? '');
        }

        $title = $metaTitle !== ''
            ? $metaTitle
            : ($pageTitle !== '' ? $pageTitle.site_config('seo.title_suffix') : site_config('seo.title'));

        return [
            'title' => $title,
            'description' => $metaDescription !== '' ? $metaDescription : site_config('seo.description'),
            'canonical' => $canonical !== '' ? $canonical : $request->url(),
            'og_image' => $ogImage !== '' ? $ogImage : asset(site_config('seo.og_image')),
            'og_type' => $ogType !== '' ? $ogType : 'website',
            'robots' => $robots !== '' ? $robots : 'index, follow',
        ];
    }
}
