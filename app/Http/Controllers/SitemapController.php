<?php

namespace App\Http\Controllers;

use App\Support\SitemapBuilder;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(SitemapBuilder $builder): Response
    {
        return response()
            ->view('sitemap.index', ['urls' => $builder->build()])
            ->header('Content-Type', 'application/xml');
    }
}
