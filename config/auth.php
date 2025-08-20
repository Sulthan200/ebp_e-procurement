<?php

return [
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'vendor' => [
            'driver' => 'session',
            'provider' => 'vendors',
        ],
        'api' => [
            'driver' => 'sanctum', // atau 'token' kalau belum pakai sanctum
            'provider' => 'users',
            // 'hash' => false, // opsional jika pakai token driver
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'vendors' => [
            'driver' => 'eloquent',
            'model' => App\Models\Vendor\Vendor::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'vendors' => [
            'provider' => 'vendors',
            'table' => 'password_reset_tokens', // Buat tabel ini kalau perlu reset password vendor
            'expire' => 60,
            'throttle' => 60,
        ],
    ],
];
