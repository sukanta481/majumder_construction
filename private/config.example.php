<?php

// Copy to config.php and fill in. Never commit config.php.
return [
    'base_url' => 'http://localhost/Majumder_construction/public_html',
    'debug' => false,
    // true shows the form without SMTP and hides the site from Google. Must be false when live.
    'preview' => false,
    'smtp' => [
        'host' => '',
        'port' => 465,
        'secure' => 'ssl', // 'ssl' for port 465, 'tls' for port 587
        'username' => '',
        'password' => '',
        'from' => '',
        'to' => '',
    ],
];
