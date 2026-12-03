<?php

return [
    'jwt' => [
        'secret' => env('JWT_SECRET'),                       // mínimo 32 caracteres
        'ttl_minutes' => (int) env('JWT_TTL_MINUTES', 60),
        'issuer' => env('JWT_ISSUER', 'desarrollo-web-canciones'),
    ],

    // Se usa solo para crear el administrador de prueba (php artisan app:crear-admin).
    'admin' => [
        'nombre' => env('ADMIN_NOMBRE'),
        'clave' => env('ADMIN_CLAVE'),
    ],
];
