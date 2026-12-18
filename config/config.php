<?php

return [
    'sms' => [
        'base_url' => env('SMS_BASE_URL', 'https://sms.fake.uz/api'),
        'token' => env('SMS_TOKEN'),
        'telegram_bot_token' => env('SMS_TELEGRAM_BOT_TOKEN'),
        'telegram_chats' => env('SMS_TELEGRAM_CHATS'),
    ],
    'firebase' => [
        'base_url' => env('SMS_BASE_URL', 'https://sms.fake.uz/api'),
        'token' => env('FIREBASE_TOKEN'),
        'telegram_bot_token' => env('SMS_TELEGRAM_BOT_TOKEN'),
        'telegram_chats' => env('SMS_TELEGRAM_CHATS'),
    ],
    'media' => [
        'base_url' => env('MEDIA_BASE_URL', 'https://media.fake.uz/api'),
        'token' => env('MEDIA_TOKEN'),
    ],
    'crm' => [
        'base_url' => env('CRM_BASE_URL', 'https://crm.fake.uz/api'),
    ],
    'helpdesk' => [
        'base_url' => env('HELPDESK_BASE_URL', 'https://helpdesk.fake.uz/api'),
    ],
    'products' => [
        'base_url' => env('PRODUCTS_BASE_URL', 'https://products.fake.uz/api'),
    ],
    'pollwon_products' => [
        'base_url' => env('POLLWON_PRODUCTS_BASE_URL', 'https://pollwon-products.fake.uz/api'),

        'site_categories_cache_ttl' => env(
            'POLLWON_SITE_CATEGORIES_CACHE_TTL',
            env('POLLWON_PRODUCTS_SITE_CATEGORIES_CACHE_TTL', 300)
        ),

        'site_products_cache_ttl' => env('POLLWON_SITE_PRODUCTS_CACHE_TTL', 300),

        'site_sitemap_cache_ttl' => env('POLLWON_SITE_SITEMAP_CACHE_TTL', 1800),

        'counterparties_map_points_cache_ttl' => env(
            'POLLWON_COUNTERPARTIES_MAP_POINTS_CACHE_TTL',
            300
        ),
    ],
    'one_c' => [
        'base_url' => env('ONE_C_BASE_URL'),
    ],
    'api_gateway' => [
        'base_url' => env('API_GATEWAY_BASE_URL', 'https://gateway.fake.uz/api'),
        'token' => env('API_GATEWAY_TOKEN'),
    ],
    'rating' => [
        'base_url' => env('RATING_BASE_URL', 'https://rating.fake.uz/api'),
    ],
    'service_crm' => [
        'base_url' => env('SERVICE_CRM_BASE_URL', 'https://service-crm.fake.uz/api'),
    ],
    'ps_sap' => [
        'base_url' => env('PS_SAP_BASE_URL', 'https://ps-sap.fake.uz/api'),
        'timeout' => env('PS_SAP_TIMEOUT'),
    ],
    'epamarket' => [
        'base_url' => env('EPAMARKET_BASE_URL', 'https://epamarket.fake.uz/api'),
    ],
    'pos' => [
        'base_url' => env('POS_BASE_URL', 'http://epa-pos-api.test/api'),
    ],
    'call_service' => [
        'base_url' => env('CALL_SERVICE_BASE_URL', 'https://call-service.fake.uz/api'),
        'timeout' => env('CALL_SERVICE_TIMEOUT'),
    ],
    'pollwon_site' => [
        'base_url' => env('POLLWON_SITE_BASE_URL', 'https://pollwon-site.fake.uz/api'),
    ],

    'cache' => env('HTTP_CLIENT_CACHE', false),
];
