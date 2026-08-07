<?php

return [

  /*
  |--------------------------------------------------------------------------
  | Default admin site slug
  |--------------------------------------------------------------------------
  |
  | Used when redirecting legacy admin URLs and as the default open sidebar group.
  |
  */

  'default_site_slug' => 'canberra-account',

  /*
  |--------------------------------------------------------------------------
  | Site slugs (URL) mapped to site_key (database)
  |--------------------------------------------------------------------------
  */

  'site_slugs' => [
    'canberra-group' => 'main-site',
    'canberra-account' => 'canberra-account',
    'cbr-homeloan' => 'cbr-home-loan',
    'cbr-advisory' => 'cbr-advisory',
  ],

  /*
  |--------------------------------------------------------------------------
  | Modules available per site_key
  |--------------------------------------------------------------------------
  */

  'site_modules' => [
    'main-site' => ['companies', 'contacts'],
    'canberra-account' => ['pages', 'services', 'team', 'insights', 'companies', 'testimonials', 'faqs', 'contacts'],
    'cbr-home-loan' => ['pages', 'services', 'team', 'insights', 'companies', 'testimonials', 'faqs', 'contacts'],
    'cbr-advisory' => ['overview', 'insights', 'about', 'team', 'testimonials', 'contacts', 'services', 'faqs', 'pages', 'companies'],
  ],

  /*
  |--------------------------------------------------------------------------
  | Per-site module label overrides
  |--------------------------------------------------------------------------
  */

  'module_label_overrides' => [
    'cbr-advisory' => [
      'overview' => 'Overview',
      'insights' => 'Blog / Resources',
      'about' => 'About & CEO',
      'team' => 'Meet the Team',
      'contacts' => 'Contact Enquiries',
      'testimonials' => 'Testimonials',
    ],
  ],

  /*
  |--------------------------------------------------------------------------
  | Module definitions
  |--------------------------------------------------------------------------
  */

  'modules' => [
    'overview' => [
      'label' => 'Overview',
      'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z',
      'parameter' => 'overview',
    ],
    'about' => [
      'label' => 'About & CEO',
      'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
      'parameter' => 'about',
    ],
    'pages' => [
      'label' => 'Pages',
      'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
      'parameter' => 'page',
    ],
    'services' => [
      'label' => 'Services',
      'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
      'parameter' => 'service',
    ],
    'team' => [
      'label' => 'Team',
      'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
      'parameter' => 'team_member',
    ],
    'insights' => [
      'label' => 'Insights',
      'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
      'parameter' => 'article',
    ],
    'companies' => [
      'label' => 'Companies',
      'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
      'parameter' => 'company',
    ],
    'testimonials' => [
      'label' => 'Testimonials',
      'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
      'parameter' => 'testimonial',
    ],
    'faqs' => [
      'label' => 'FAQs',
      'icon' => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
      'parameter' => 'faq',
    ],
    'contacts' => [
      'label' => 'Contacts',
      'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
      'parameter' => 'contact',
    ],
  ],
];
