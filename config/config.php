<?php
// Force UTC timezone to ensure consistency between CLI and Web contexts
// for DATETIME column comparisons in MySQL.
date_default_timezone_set('UTC');

return [
    'db' => [
        'host' => 'localhost',
        'name' => 'email_app',
        'user' => 'root',
        'pass' => '',
    ],
    'app' => [
        'name' => 'Email Marketing App',
        'url' => 'http://email-mkg-app.test',
    ]
];
