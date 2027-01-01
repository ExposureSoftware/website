<?php

return [

    /*
    | Home page sections that can be turned off until they have real content.
    | A disabled section is neither rendered nor linked from the navigation.
    */
    'sections' => [
        'portfolio' => false,
        'pricing' => false,
        'testimonials' => false,
        'blog' => false,
    ],

    /*
    | Public contact details shown on the site. Anything left empty is hidden.
    */
    'contact' => [
        'email' => env('SITE_CONTACT_EMAIL'),
        'phone' => env('SITE_CONTACT_PHONE'),
        'location' => env('SITE_CONTACT_LOCATION'),
    ],

    /*
    | Social profile URLs, keyed by network. Networks without a URL are hidden.
    */
    'social' => [
        'LinkedIn' => env('SITE_SOCIAL_LINKEDIN'),
        'GitHub' => env('SITE_SOCIAL_GITHUB'),
        'X' => env('SITE_SOCIAL_X'),
        'Facebook' => env('SITE_SOCIAL_FACEBOOK'),
        'Instagram' => env('SITE_SOCIAL_INSTAGRAM'),
    ],

];
