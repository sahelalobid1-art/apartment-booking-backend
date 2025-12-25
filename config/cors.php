<?php

return [

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'], // كل الأصول مسموحة (تطوير)
    // في حال استخدام جهاز فعلي ضع هنا IP السيرفر: 'http://192.168.1.100:8000'

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
