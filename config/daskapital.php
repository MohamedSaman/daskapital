<?php

return [
    'entity_name' => env('DASKAPITAL_ENTITY_NAME', 'Das Kapital Limited'),
    'brand_name' => env('DASKAPITAL_BRAND_NAME', 'Das Kapital Limited'),
    'email' => env('DASKAPITAL_CONTACT_EMAIL', 'daskapitalltd@gmail.com'),
    'phone' => env('DASKAPITAL_CONTACT_PHONE', '+675 75388212'),
    'address' => env('DASKAPITAL_ADDRESS', 'P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New Guinea'),
    'default_og_image' => '/images/og-das-kapital.png',

    // Folder the home industry tiles look in for <slug>.webp. Served from /images/industries/.
    'industry_images_path' => public_path('images/industries'),

    // Brand colours for places that cannot use the Tailwind theme (inline email styles).
    // Keep in step with the @theme block in resources/css/app.css.
    'colors' => [
        'primary' => '#0369A1',
        'primary_dark' => '#075985',
        'accent' => '#0284C7',
        'tint' => '#F0F9FF',
        'ink' => '#0F2233',
    ],
];
