<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin notification email
    |--------------------------------------------------------------------------
    |
    | Optional operations inbox. By default site owner emails are used instead
    | so each business only receives its own enquiries. Set
    | NOTIFICATIONS_CC_ADMIN=true to also CC this address.
    |
    */

    'admin_email' => env('ADMIN_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Non-production contact override
    |--------------------------------------------------------------------------
    |
    | When set (and APP_ENV is not production, unless force is true), all contact
    | / lead owner notifications are redirected here to avoid emailing real owners.
    |
    */

    'contact_email_override' => env('CONTACT_EMAIL_OVERRIDE'),

    'force_contact_email_override' => env('FORCE_CONTACT_EMAIL_OVERRIDE', false),

    /*
    |--------------------------------------------------------------------------
    | Also CC the global ADMIN_EMAIL on every enquiry
    |--------------------------------------------------------------------------
    */

    'cc_admin_on_enquiries' => env('NOTIFICATIONS_CC_ADMIN', false),

];
