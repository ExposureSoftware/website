<?php

/*
| The business name as shown to visitors, set once here and built into the
| values below. Kept apart from app.name, which comes from the environment
| and also prefixes shared cache keys.
*/
$name = 'Exposure Software';

return [

    'name' => $name,

    /*
    | Default page title and meta description, used by search results and
    | link previews. A page can pass its own to the site layout.
    */
    'title' => "{$name} | Web Development in Central Florida",
    'description' => 'Web development for small and mid-sized businesses across Central Florida, from Tampa to Orlando. Websites and web apps, from first idea to launch.',

    /*
    | The site's tagline, used wherever the brand needs a one-line summary.
    */
    'tagline' => 'Big-agency experience, small-business attention.',

    /*
    | The business behind the site, described to search engines as structured
    | data. Only the town and ZIP code are published, never a street address.
    */
    'business' => [
        'legal_name' => "{$name} LLC",
        'founding_date' => '2020-01-16',
        'founder' => 'Marshall Davis',
        'locality' => 'Plant City',
        'region' => 'FL',
        'postal_code' => '33565',
        'country' => 'US',
        'area_served' => ['Central Florida', 'Tampa', 'Orlando'],
    ],

    /*
    | The image shown when the site is shared on LinkedIn and elsewhere.
    */
    'share_image' => [
        'path' => 'og-image.png',
        'width' => 1200,
        'height' => 630,
        'alt' => "{$name}: Big-agency experience, small-business attention. Web development in Central Florida.",
    ],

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
