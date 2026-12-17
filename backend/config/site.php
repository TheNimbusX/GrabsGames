<?php

return [
    'locales' => ['en', 'ru', 'es'],
    'default_locale' => 'en',
    'frontend_url' => rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/'),
    'contact_mail_to' => env('CONTACT_MAIL_TO'),
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
