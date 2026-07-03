<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SiteLayout extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
    ) {}

    public function render(): View|Closure|string
    {
        return view('layouts.master');
    }

    public function siteName(): string
    {
        return site_config('name');
    }
}
