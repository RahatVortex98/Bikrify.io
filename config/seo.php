<?php

return [
    'title' => 'E-commerce Software Company Bangladesh | Bikrify',
    'description' => 'Bikrify helps Bangladeshi businesses manage online orders, shop operations, and stock with software shaped around their work.',
    'image' => 'og-image.jpg',

    // Anything that is not production is kept out of search engines unless SEO_INDEXING says otherwise.
    'indexing' => env('SEO_INDEXING', env('APP_ENV') === 'production'),

    'google_verification' => env('GOOGLE_SITE_VERIFICATION'),
    'bing_verification' => env('BING_SITE_VERIFICATION'),
    'gtm_id' => env('GTM_ID'),
    'ga4_id' => env('GA4_ID'),
];
