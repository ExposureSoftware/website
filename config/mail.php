<?php

return [

    'mailers' => [
        'mailgun' => [
            'transport' => 'mailgun',
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],
    ],

    /*
    | Where messages from the site's contact form are delivered. A blank
    | MAIL_CONTACT_ADDRESS falls back to the from address too, since env()
    | returns an empty string rather than the default for "KEY=".
    */
    'contact' => [
        'address' => env('MAIL_CONTACT_ADDRESS') ?: env('MAIL_FROM_ADDRESS', 'hello@example.com'),
    ],

    'markdown' => [
        'theme' => 'default',

        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],

];
