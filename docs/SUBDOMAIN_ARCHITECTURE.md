# Subdomain Architecture Report — Canberra Financial Group

Generated after subdomain implementation. All **43 tests passing**.

---

## 1. Site mapping (`config/sites.php`)

| Site Key | Name | Production Host | Path Prefix (local path mode) |
|----------|------|-----------------|-------------------------------|
| `main-site` | Canberra Financial Group | `canberragroup.com.au` | `/` |
| `canberra-account` | Canberra Account | `canberraaccount.canberragroup.com.au` | `/account` |
| `cbr-home-loan` | CBR Home Loan | `cbrhomeloan.canberragroup.com.au` | `/homeloan` |
| `cbr-advisory` | CBR Asset Finance | `assetfinance.canberragroup.com.au` | `/asset-finance` |

Each site entry includes: `site_key`, `name`, `subdomain`, `domain` (optional apex override), `path_prefix`, `logo`, `theme_color`, `key_services`, `seo`, `active`, `view_namespace`, `routes_file`.

**Future dedicated domain** — set in `.env` only, no code changes:

```env
SITE_ACCOUNT_DOMAIN=canberraaccount.com.au
```

---

## 2. Production `.env`

```env
SITE_ROUTING_MODE=domain
SITE_BASE_DOMAIN=canberragroup.com.au
SITE_SCHEME=https
APP_URL=https://canberragroup.com.au
```

---

## 3. Helper functions (`app/Helpers/site.php`)

| Helper | Purpose |
|--------|---------|
| `current_site()` | Returns active `SiteKey` for the request |
| `site_config($key, $site)` | Reads from `config/sites.php` |
| `site_route($name, $params, $absolute, $site)` | Named route with cross-site host support |
| `site_url($pathOrSite, $site, $absolute)` | Site homepage or path URL |
| `site_asset($type, $site)` | Vite CSS/JS entry per site |
| `site_logo_url($site)` | Public logo asset URL |
| `subsites()` | Active subsites (excludes main-site) |

### URL generation examples (production)

```
site_url('account')           → https://canberraaccount.canberragroup.com.au/
site_url('homeloan')          → https://cbrhomeloan.canberragroup.com.au/
site_url('cbr-advisory')      → https://assetfinance.canberragroup.com.au/
site_url('canberra-account')  → https://canberraaccount.canberragroup.com.au/
site_url('main-site')         → https://canberragroup.com.au/
site_route('home', [], true, 'cbr-home-loan') → https://cbrhomeloan.canberragroup.com.au/
```

`site_url('account')` resolves by **path_prefix**, **site_key**, or **subdomain** slug.

---

## 4. Route structure (domain mode)

### Main site — `canberragroup.com.au`

| Method | URI | Route Name |
|--------|-----|------------|
| GET | `/` | `main-site.home` |
| GET | `/contact` | `main-site.contact` |
| POST | `/contact` | `main-site.contact.store` |

### Canberra Account — `canberraaccount.canberragroup.com.au`

| Method | URI | Route Name |
|--------|-----|------------|
| GET | `/` | `canberra-account.home` |
| GET | `/about` | `canberra-account.about` |
| GET | `/services` | `canberra-account.services` |
| GET | `/articles` | `canberra-account.articles.index` |
| GET | `/articles/{article}` | `canberra-account.articles.show` |
| GET/POST | `/contact` | `canberra-account.contact` / `.store` |
| POST | `/lead` | `canberra-account.lead.store` |

### CBR Home Loan — `cbrhomeloan.canberragroup.com.au`

| Method | URI | Route Name |
|--------|-----|------------|
| GET | `/` | `cbr-home-loan.home` |
| GET | `/about`, `/services`, `/loans`, `/contact` | `cbr-home-loan.*` |
| POST | `/lead` | `cbr-home-loan.lead.store` |

### CBR Asset Finance — `assetfinance.canberragroup.com.au`

| Method | URI | Route Name |
|--------|-----|------------|
| GET | `/` | `cbr-advisory.home` |
| GET | `/about`, `/services`, `/blogs`, `/contact` | `cbr-advisory.*` |
| POST | `/lead` | `cbr-advisory.lead.store` |

### Global routes (all hosts)

| URI | Purpose |
|-----|---------|
| `/sitemap.xml` | Multi-site sitemap (domain-aware URLs) |
| `/robots.txt` | Crawler rules |
| `/auth/*` | Authentication |
| `/admin/*` | Admin portal |

---

## 5. Middleware & site detection

| Middleware | Role |
|------------|------|
| `IdentifySite` | Resolves site from host (domain mode) or path prefix (path mode); aborts 404 for inactive subsites |
| `EnsureSite` (`site:{key}`) | Ensures route group matches detected site |

**Core services:**

- `App\Support\SiteManager` — resolution, hosts, active sites, identifiers
- `App\Support\SiteUrlGenerator` — cross-host URL generation
- `App\Support\SiteRouteRegistrar` — registers path and/or domain route groups

---

## 6. Navigation

### Main site navbar

Home → Canberra Account → CBR Home Loan → CBR Asset Finance → Contact

All company links use `site_url($subsiteKey)` — no hardcoded domains.

### Subsite navbar

Home → About → Services → Contact → **Back to Group** (`site_url('main-site')`)

---

## 7. Company cards (main homepage)

`resources/views/components/ui/company-card.blade.php` reads all data from `config/sites.php`:

- Logo (`site_logo_url()`)
- Name, description, theme color, key services
- Link: `site_url($siteKey)`
- Premium hover effects via `.company-card` CSS

---

## 8. Local development

### Path mode

```env
SITE_ROUTING_MODE=path
SITE_BASE_DOMAIN=localhost
```

URLs: `http://localhost/account`, `/homeloan`, `/asset-finance`

### Domain mode

```env
SITE_ROUTING_MODE=domain
SITE_BASE_DOMAIN=canberragroup.test   # or localhost
```

Hosts file (`canberragroup.test`):

```
127.0.0.1 canberragroup.test
127.0.0.1 canberraaccount.canberragroup.test
127.0.0.1 cbrhomeloan.canberragroup.test
127.0.0.1 assetfinance.canberragroup.test
```

Or with `SITE_BASE_DOMAIN=localhost`:

```
http://canberraaccount.localhost:8000
http://cbrhomeloan.localhost:8000
http://assetfinance.localhost:8000
```

On `127.0.0.1` / `localhost`, cross-site links automatically use path URLs (`/account`) for convenience without hosts file.

---

## 9. SEO

- Canonical, Open Graph, and sitemap URLs generated via `SiteUrlGenerator` / `site_route()` / `site_url()`
- No hardcoded production domains in Blade templates
- Sitemap lists all sites with correct subdomain URLs in domain mode

---

## 10. Verification commands

```bash
php artisan config:clear
php artisan test
php artisan route:list
```

---

## 11. Key files

| File | Responsibility |
|------|----------------|
| `config/sites.php` | Single source of truth |
| `app/Support/SiteManager.php` | Site resolution & hosts |
| `app/Support/SiteUrlGenerator.php` | URL helpers backend |
| `app/Support/SiteRouteRegistrar.php` | Dynamic route registration |
| `app/Helpers/site.php` | Global helper functions |
| `app/Http/Middleware/IdentifySite.php` | Request site detection |
| `resources/views/components/ui/company-card.blade.php` | Main site company cards |
| `resources/views/components/layout/navbar.blade.php` | Per-site navigation |
