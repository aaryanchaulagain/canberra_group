<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\Service;
use App\Models\Site;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard.index', [
            'stats' => [
                'sites' => Site::query()->count(),
                'services' => Service::query()->count(),
                'articles' => Article::query()->count(),
                'contacts' => Contact::query()->count(),
                'leads' => Lead::query()->count(),
            ],
            'recentContacts' => Contact::query()->latest()->limit(5)->get(),
            'recentLeads' => Lead::query()->latest()->limit(5)->get(),
        ]);
    }
}
