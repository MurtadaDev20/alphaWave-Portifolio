<?php

return [
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@alphawave.tech'),
        // Leave empty to have the seeder generate a random password and print it once.
        'password' => env('ADMIN_PASSWORD'),
    ],
];
