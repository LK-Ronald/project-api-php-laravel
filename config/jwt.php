<?php

return [
    'secret' => env('JWT_SECRET'),
    'ttl' => env('JWT_TTL', 900),
    'issuer' => env('JWT_ISSUER', env('APP_URL', 'http://localhost')),
    'audience' => env('JWT_AUDIENCE', 'calificaciones-api'),
    'algorithm' => env('JWT_ALGORITHM', 'HS256'),
    'type' => env('JWT_TYPE', 'JWT'),
];
