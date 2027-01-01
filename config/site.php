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
    | Public contact details shown on the site. Anything left null is hidden.
    */
    'contact' => [
        'email' => null,
        'phone' => null,
        'location' => null,
    ],

    /*
    | Social profile URLs, keyed by network. Networks left null are hidden.
    */
    'social' => [
        'LinkedIn' => null,
        'GitHub' => null,
        'X' => null,
        'Facebook' => null,
        'Instagram' => null,
    ],

];
