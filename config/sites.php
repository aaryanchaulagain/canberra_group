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

            'owner_notification_email' => env('MAIN_SITE_CONTACT_EMAIL', env('ADMIN_EMAIL')),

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

            'owner_notification_email' => env(
                'CANBERRA_ACCOUNTS_CONTACT_EMAIL',
                'subash@canberraaccounts.com.au'
            ),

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

            'owner_notification_email' => env(
                'CBR_HOME_LOAN_CONTACT_EMAIL',
                'admin@cbrhomeloans.com.au'
            ),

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

            'name' => 'CBR Asset Finance',

            'card_label' => 'CBR Asset Finance',

            'card_cta' => 'Explore Asset Finance',

            'domain' => env('SITE_ASSET_FINANCE_DOMAIN', env('SITE_ADVISORY_DOMAIN')),

            'subdomain' => env('SITE_ASSET_FINANCE_SUBDOMAIN', env('SITE_ADVISORY_SUBDOMAIN', 'assetfinance')),

            'path_prefix' => env('SITE_ASSET_FINANCE_PATH', 'asset-finance'),

            'logo' => 'images/cbr-advisory/logo.svg',

            'theme_color' => '#C99445',

            'owner_notification_email' => env(
                'CBR_ASSET_FINANCE_CONTACT_EMAIL',
                'admin@cbrhomeloans.com.au'
            ),

            'active' => env('SITE_ASSET_FINANCE_ACTIVE', env('SITE_ADVISORY_ACTIVE', true)),

            'key_services' => [

                'Vehicle Finance',

                'Equipment Finance',

                'Machinery Finance',

                'Commercial Asset Finance',

            ],

            'seo' => [

                'title' => 'Asset Finance Canberra | Vehicle & Equipment Finance | CBR Asset Finance',

                'title_suffix' => ' | CBR Asset Finance',

                'description' => 'Flexible asset finance solutions for Australian businesses, professionals and individuals looking to acquire vehicles, equipment, machinery and other business assets.',

                'keywords' => 'asset finance canberra, equipment finance canberra, vehicle finance canberra, machinery finance canberra, truck finance canberra, commercial vehicle finance ACT',

                'og_image' => 'images/cbr-advisory/og.jpg',

            ],

            'view_namespace' => 'cbr-advisory',

            'asset_key' => 'cbr-advisory',

            'routes_file' => 'cbr-advisory.php',

        ],

    ],



];


