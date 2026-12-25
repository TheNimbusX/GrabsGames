<?php

return [
    'locales' => ['en', 'ru', 'es'],
    'default_locale' => 'en',
    'frontend_url' => rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/'),
    'geo_database' => env('GEO_DATABASE', storage_path('app/geo/dbip-city.mmdb')),
    'network_database' => env('NETWORK_DATABASE', storage_path('app/geo/dbip-asn.mmdb')),
    // Public by design: the same value is served at /<key>.txt (frontend/public) to prove the site is ours.
    'indexnow_key' => env('INDEXNOW_KEY', 'f89c36e14c4fe9a136bb8554f0a90a69'),
    'contact_mail_to' => env('CONTACT_MAIL_TO'),
    // Language of the letters the studio gets itself.
    'owner_locale' => env('OWNER_LOCALE', 'ru'),
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
