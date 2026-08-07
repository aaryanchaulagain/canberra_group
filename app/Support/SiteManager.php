<?php

namespace App\Support;

use App\Enums\SiteKey;
use Illuminate\Http\Request;
use InvalidArgumentException;

class SiteManager
{
    protected ?SiteKey $current = null;

    /** @var array<string, array<string, mixed>>|null */
    protected ?array $activeSitesCache = null;

    /** @var array<string, string|null> */
    protected array $hostForCache = [];

    public function setCurrent(SiteKey $site): void
    {
        $this->current = $site;
    }

    public function current(): ?SiteKey
    {
        return $this->current;
    }

    public function currentOrFail(): SiteKey
    {
        if ($this->current === null) {
            throw new InvalidArgumentException('No site has been identified for this request.');
        }

        return $this->current;
    }

    public function usesPathRouting(): bool
    {
        return config('sites.routing_mode', 'path') === 'path';
    }

    public function usesDomainRouting(): bool
    {
        return ! $this->usesPathRouting();
    }

    public function resolveFromRequest(Request $request): SiteKey
    {
        if ($this->usesPathRouting()) {
            return $this->resolveFromPath($request);
        }

        return $this->resolveFromDomainWithPathFallback($request);
    }

    protected function resolveFromDomainWithPathFallback(Request $request): SiteKey
    {
        $fromDomain = $this->resolveFromDomain($request);

        if ($this->servesMainSiteOnAnyHost() && $fromDomain === SiteKey::MainSite) {
            $fromPath = $this->resolveFromPath($request);

            if ($fromPath !== SiteKey::MainSite) {
                return $fromPath;
            }
        }

        return $fromDomain;
    }

    public function resolveFromDomain(Request $request): SiteKey
    {
        $host = strtolower($request->getHost());

        foreach ($this->activeSites() as $key => $site) {
            $customDomain = $this->normalizeHost($site['domain'] ?? null);

            if ($customDomain !== null && $host === $customDomain) {
                return SiteKey::from($key);
            }
        }

        $baseDomain = $this->baseDomain();

        if ($host === $baseDomain || $this->isLocalMainSiteHost($host)) {
            return SiteKey::MainSite;
        }

        $suffix = '.'.$baseDomain;

        if (str_ends_with($host, $suffix)) {
            $subdomain = substr($host, 0, -strlen($suffix));

            foreach ($this->activeSites() as $key => $site) {
                if (($site['subdomain'] ?? '') === $subdomain) {
                    return SiteKey::from($key);
                }
            }
        }

        return SiteKey::MainSite;
    }

    /**
     * Resolve a site from site_key, path_prefix, or subdomain slug.
     * Enables site_url('account') and site_route('home', site: 'account').
     */
    public function resolveSiteIdentifier(string $identifier): ?SiteKey
    {
        $identifier = strtolower(trim($identifier, '/'));

        if ($identifier === '') {
            return null;
        }

        foreach ($this->activeSites() as $key => $site) {
            if ($identifier === $key) {
                return SiteKey::from($key);
            }

            if ($identifier === ($site['path_prefix'] ?? '')) {
                return SiteKey::from($key);
            }

            if ($identifier === ($site['subdomain'] ?? '')) {
                return SiteKey::from($key);
            }
        }

        return null;
    }

    public function isActive(SiteKey $site): bool
    {
        return (bool) ($this->config($site)['active'] ?? true);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function activeSites(): array
    {
        return $this->activeSitesCache ??= collect(config('sites.sites', []))
            ->filter(fn (array $site): bool => (bool) ($site['active'] ?? true))
            ->all();
    }

    public function resolveFromPath(Request $request): SiteKey
    {
        $segment = $request->segment(1);

        foreach ($this->activeSites() as $key => $site) {
            $prefix = $site['path_prefix'] ?? '';

            if ($prefix !== '' && $segment === $prefix) {
                return SiteKey::from($key);
            }
        }

        return SiteKey::MainSite;
    }

    /**
     * In local/testing domain mode, serve the main site on 127.0.0.1 / localhost
     * as well as the apex domain, and register cache-safe path dual routes.
     */
    public function servesMainSiteOnAnyHost(): bool
    {
        return $this->usesDomainRouting() && app()->environment(['local', 'testing']);
    }

    /**
     * In local domain mode, optionally emit path URLs (/account, /asset-finance)
     * so subsite cards work before every subdomain is added to the hosts file.
     */
    public function usesLocalPathLinks(): bool
    {
        if (! config('sites.local_path_links', false)) {
            return false;
        }

        if (! $this->servesMainSiteOnAnyHost()) {
            return false;
        }

        // Console / queue: prefer path links when the flag is on so generated
        // emails and sitemaps match local browsing on 127.0.0.1.
        if (! request()) {
            return true;
        }

        $host = strtolower((string) request()->getHost());

        return in_array($host, ['127.0.0.1', 'localhost', $this->baseDomain()], true);
    }

    /**
     * Whether local dual-access path named routes exist (e.g. cbr-advisory.path.home).
     */
    public function hasLocalPathRouteVariant(SiteKey $site): bool
    {
        if ($site === SiteKey::MainSite) {
            return false;
        }

        return \Illuminate\Support\Facades\Route::has($site->value.'.path.home');
    }

    public function absoluteUrl(string $host, string $path = '/'): string
    {
        $path = '/'.ltrim($path, '/');
        $url = $this->scheme().'://'.$host.$path;

        $port = $this->developmentPort();

        if ($port === null || str_contains($host, ':')) {
            return $url;
        }

        return preg_replace(
            '#^(https?://'.preg_quote($host, '#').')(/|$)#',
            '$1:'.$port.'$2',
            $url,
            1,
        ) ?? $url;
    }

    public function developmentPort(): ?int
    {
        if (! app()->environment('local')) {
            return null;
        }

        if (request()) {
            $port = request()->getPort();

            if ($port && ! in_array($port, [80, 443], true)) {
                return $port;
            }
        }

        $parsed = parse_url((string) config('app.url'));

        if (isset($parsed['port']) && ! in_array((int) $parsed['port'], [80, 443], true)) {
            return (int) $parsed['port'];
        }

        return null;
    }

    /**
     * Host used when routing_mode is "domain". Null in path mode.
     */
    public function hostFor(SiteKey $site): ?string
    {
        $cacheKey = $site->value;

        if (array_key_exists($cacheKey, $this->hostForCache)) {
            return $this->hostForCache[$cacheKey];
        }

        if ($this->usesPathRouting()) {
            return $this->hostForCache[$cacheKey] = null;
        }

        $config = $this->config($site);
        $customDomain = $this->normalizeHost($config['domain'] ?? null);

        if ($customDomain !== null) {
            return $this->hostForCache[$cacheKey] = $customDomain;
        }

        if ($site === SiteKey::MainSite) {
            return $this->hostForCache[$cacheKey] = $this->baseDomain();
        }

        $subdomain = $config['subdomain'] ?? '';

        return $this->hostForCache[$cacheKey] = $subdomain !== ''
            ? "{$subdomain}.{$this->baseDomain()}"
            : $this->baseDomain();
    }

    public function baseDomain(): string
    {
        return strtolower(config('sites.base_domain', 'localhost'));
    }

    public function scheme(): string
    {
        $configured = config('sites.scheme');

        if (is_string($configured) && $configured !== '') {
            return $configured;
        }

        if (app()->environment('local')) {
            $parsed = parse_url((string) config('app.url'));

            return $parsed['scheme'] ?? 'http';
        }

        if (! app()->runningInConsole() && request()) {
            return request()->getScheme();
        }

        return 'https';
    }

    /**
     * @return array<string, mixed>
     */
    public function config(SiteKey $site): array
    {
        return $site->config();
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return config('sites.sites', []);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function subsites(): array
    {
        return collect($this->activeSites())
            ->except('main-site')
            ->all();
    }

    public function siteKeyFromRouteName(string $routeName): ?SiteKey
    {
        $prefix = explode('.', $routeName, 2)[0] ?? '';

        return SiteKey::tryFrom($prefix);
    }

    protected function normalizeHost(?string $host): ?string
    {
        if ($host === null || $host === '') {
            return null;
        }

        return strtolower($host);
    }

    protected function isLocalMainSiteHost(string $host): bool
    {
        return $this->servesMainSiteOnAnyHost()
            && in_array($host, ['localhost', '127.0.0.1'], true);
    }
}
