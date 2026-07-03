<?php



return [



    /*

    |--------------------------------------------------------------------------

    | Routing mode

    |--------------------------------------------------------------------------

    |

    | path   — subsites under the main domain (e.g. canberragroup.com.au/account)

    | domain — subsites on subdomains or custom apex domains

    |

    */



    'routing_mode' => env('SITE_ROUTING_MODE', 'path'),



    /*

    |--------------------------------------------------------------------------

    | Base domain & scheme

    |--------------------------------------------------------------------------

    |

    | Used for the main site apex and as the suffix for subdomain hosts.

    | Set per-site "domain" to migrate a subsite to its own apex later

    | (e.g. canberraaccount.com.au) without changing routes or views.

    |

    */



    'base_domain' => env('SITE_BASE_DOMAIN', 'localhost'),

    'scheme' => env('SITE_SCHEME', null),

    /*
    |--------------------------------------------------------------------------
    | Local path links
    |--------------------------------------------------------------------------
    |
    | When true, browsing via 127.0.0.1 / localhost uses /account style links.
    | When false (recommended for subdomain testing), links use real subdomains
    | like canberraaccount.canberragroup.test (requires hosts file).
    |
    */

    'local_path_links' => env('SITE_LOCAL_PATH_LINKS', false),



    /*

    |--------------------------------------------------------------------------

    | Registered sites

    |--------------------------------------------------------------------------

    |

    | site_key     — stable identifier (matches array key)

    | domain       — optional dedicated apex (env); when empty, subdomain is used

    | subdomain    — host prefix in domain mode (e.g. canberraaccount)

    | path_prefix  — URL prefix in path mode (e.g. account → /account)

    | active       — when false, site routes and links are disabled

    |

    */



    'sites' => [

        'main-site' => [

            'site_key' => 'main-site',

            'name' => 'Canberra Financial Group',

            'domain' => env('SITE_MAIN_DOMAIN'),

            'subdomain' => null,

            'path_prefix' => '',

            'logo' => 'images/main-site/logo.svg',

            'theme_color' => '#0f172a',

            'active' => env('SITE_MAIN_ACTIVE', true),

            'key_services' => [],

            'seo' => [

                'title' => 'Canberra Financial Group',

                'title_suffix' => ' | Canberra Financial Group',

                'description' => 'Canberra Financial Group — trusted financial services across accounting, lending, and advisory.',

                'keywords' => 'canberra, financial services, finance, accounting, home loans, advisory',

                'og_image' => 'images/main-site/og.jpg',

            ],

            'view_namespace' => 'main-site',

            'asset_key' => 'main-site',

            'routes_file' => 'main-site.php',

        ],



        'canberra-account' => [

            'site_key' => 'canberra-account',

            'name' => 'Canberra Accountants',

            'card_label' => 'CanberraAccount',

            'domain' => env('SITE_ACCOUNT_DOMAIN'),

            'subdomain' => env('SITE_ACCOUNT_SUBDOMAIN', 'canberraaccount'),

            'path_prefix' => 'account',

            'logo' => 'images/canberra-account/logo.png',

            'theme_color' => '#1e40af',

            'active' => env('SITE_ACCOUNT_ACTIVE', true),

            'key_services' => [

                'Tax & Compliance',

                'Bookkeeping',

                'SMSF Administration',

                'Business Advisory',

            ],

            'seo' => [

                'title' => 'Accounting & Taxation Experts | Canberra Accountants',

                'title_suffix' => ' | Canberra Accountants',

                'description' => 'Canberra Accountants delivers premium accounting, taxation, SMSF, and business advisory services across Canberra, Sydney, Hobart, Adelaide and Australia-wide.',

                'keywords' => 'accounting, bookkeeping, tax, smsf, canberra accountants',

                'og_image' => 'images/canberra-account/logo.png',

            ],

            'view_namespace' => 'canberra-account',

            'asset_key' => 'canberra-account',

            'routes_file' => 'canberra-account.php',

        ],



        'cbr-home-loan' => [

            'site_key' => 'cbr-home-loan',

            'name' => 'CBR Home Loan',

            'domain' => env('SITE_HOMELOAN_DOMAIN'),

            'subdomain' => env('SITE_HOMELOAN_SUBDOMAIN', 'cbrhomeloan'),

            'path_prefix' => 'homeloan',

            'logo' => 'images/cbr-home-loan/logo.svg',

            'theme_color' => '#047857',

            'active' => env('SITE_HOMELOAN_ACTIVE', true),

            'key_services' => [

                'First Home Buyers',

                'Investment Loans',

                'Refinancing',

                'Construction Finance',

            ],

            'seo' => [

                'title' => 'CBR Home Loan',

                'title_suffix' => ' | CBR Home Loan',

                'description' => 'Expert mortgage broking for home buyers, investors, and refinancers across Australia.',

                'keywords' => 'home loan, mortgage, lending, broker, canberra',

                'og_image' => 'images/cbr-home-loan/og.jpg',

            ],

            'view_namespace' => 'cbr-home-loan',

            'asset_key' => 'cbr-home-loan',

            'routes_file' => 'cbr-home-loan.php',

        ],



        'cbr-advisory' => [

            'site_key' => 'cbr-advisory',

            'name' => 'CBR Advisory',

            'domain' => env('SITE_ADVISORY_DOMAIN'),

            'subdomain' => env('SITE_ADVISORY_SUBDOMAIN', 'cbradvisory'),

            'path_prefix' => 'advisory',

            'logo' => 'images/cbr-advisory/logo.svg',

            'theme_color' => '#c9a227',

            'active' => env('SITE_ADVISORY_ACTIVE', true),

            'key_services' => [

                'Business Advisory',

                'Tax Advisory',

                'Virtual CFO Services',

                'Cash Flow Planning',

            ],

            'seo' => [

                'title' => 'Business Advisory Canberra | CBR Advisory',

                'title_suffix' => ' | CBR Advisory',

                'description' => 'Practical business advisory, tax advisory, cash flow planning, business structuring and virtual CFO support for Australian business owners.',

                'keywords' => 'business advisory canberra, tax advisory, cash flow planning, virtual cfo, business structuring, growth strategy',

                'og_image' => 'images/cbr-advisory/og.jpg',

            ],

            'view_namespace' => 'cbr-advisory',

            'asset_key' => 'cbr-advisory',

            'routes_file' => 'cbr-advisory.php',

        ],

    ],



];


