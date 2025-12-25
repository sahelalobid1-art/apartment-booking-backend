<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Broadcaster
    |--------------------------------------------------------------------------
    |
    | هذا الخيار يحدد Broadcaster الافتراضي الذي سيتم استخدامه من قبل
    | التطبيق عندما تقوم بإرسال Broadcast للـ Events. يمكنك تغييره
    | حسب الحاجة.
    |
    */

    'default' => env('BROADCAST_DRIVER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Broadcaster Connections
    |--------------------------------------------------------------------------
    |
    | هنا يتم تعريف جميع الاتصالات الممكنة. يمكنك ضبط Pusher، Redis،
    | أو أي Broadcaster آخر.
    |
    */

    'connections' => [

        'pusher' => [
            'driver' => 'pusher',
            'key' => env('PUSHER_APP_KEY'),
            'secret' => env('PUSHER_APP_SECRET'),
            'app_id' => env('PUSHER_APP_ID'),
            'options' => [
                'cluster' => env('PUSHER_APP_CLUSTER'),
                'useTLS' => true,
            ],
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
        ],

        'log' => [
            'driver' => 'log',
        ],

        'null' => [
            'driver' => 'null',
        ],

    ],

];
