<?php

return [
    'shared_secret' => env('ERP_SHARED_SECRET', ''),
    'allowed_domain' => env('ERP_ALLOWED_DOMAIN', 'http://127.0.0.1:8000'),
    'token_ttl' => (int) env('ERP_TOKEN_TTL', 3600),
];
