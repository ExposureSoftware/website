<?php

return [

    /*
    | Default page title and meta description, used by search results and
    | link previews. A page can pass its own to the site layout.
    */
    'title' => 'Exposure Software | Web Development in Central Florida',
    'description' => 'Web development for small and mid-sized businesses across Central Florida, from Tampa to Orlando. Websites and web apps, from first idea to launch.',

    /*
    | The site's tagline, used wherever the brand needs a one-line summary.
    */
    'tagline' => 'Big-agency experience, small-business attention.',

    /*
    | Home page sections that can be turned off until they have real content.
    | A disabled section is neither rendered nor linked from the navigation.
    */
    'sections' => [
        'portfolio' => false,
        'testimonials' => false,
        'blog' => false,
    ],

    /*
    | Public contact details shown on the site. Anything left null is hidden.
    | No street address or phone number is published for now.
    */
    'contact' => [
        'email' => 'contact@exposuresoftware.com',
        'phone' => null,
        'location' => 'Plant City, Florida · Serving Tampa to Orlando',
    ],

    /*
    | Where visitors can book a call. Left null, the booking button is hidden.
    */
    'booking_url' => 'https://calendly.com/marshall-exposuresoftware/30min',

    /*
    | Social profile URLs, keyed by network. Networks left null are hidden.
    */
    'social' => [
        'LinkedIn' => 'https://www.linkedin.com/company/exposure-software/',
        'GitHub' => 'https://github.com/ExposureSoftware',
        'X' => null,
        'Facebook' => null,
        'Instagram' => null,
    ],

];
