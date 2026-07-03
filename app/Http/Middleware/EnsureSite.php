<?php

namespace App\Http\Middleware;

use App\Enums\SiteKey;
use App\Support\SiteManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSite
{
    public function __construct(
        protected SiteManager $sites,
    ) {}

    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $site): Response
    {
        $expected = SiteKey::from($site);
        $current = $this->sites->current();

        if ($current !== $expected) {
            abort(404);
        }

        return $next($request);
    }
}
