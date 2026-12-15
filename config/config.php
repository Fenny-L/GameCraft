<?php

//cấu hình db, session, appname ............

declare(strict_types=1);

$env = static function (string $envKey, string $default = ''): string {
    $envValue = getenv($envKey);

    return ($envValue === false || $envValue === '') ? $default : $envValue;
};

$envSet = static function (string $envKey): bool {
    $envValue = getenv($envKey);

    return $envValue !== false && $envValue !== '';
};
// cau hình mấy cái này
$settings = [
    'app' => [
        'name'   => $env('APP_NAME', 'GameCraft'),
        'env'    => $env('APP_ENV', 'production'),
        'debug'  => filter_var($env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL),
        'url'    => rtrim($env('APP_URL', ''), '/'),
        'locale' => 'vi',
        'timezone' => 'Asia/Ho_Chi_Minh',
    ],
    //cấu hình db
    'db' => [
        'host'     => $env('DB_HOST', 'localhost'),
        'port'     => $env('DB_PORT', '3306'),
        'database' => $env('DB_DATABASE', 'gamecraft'),
        'username' => $env('DB_USERNAME', 'root'),
        'password' => $env('DB_PASSWORD', ''),
        'charset'  => 'utf8mb4',
    ],

    'session' => [
        'name' => 'gamecraft_session',
    ],

    'upload' => [
        'dir'       => __DIR__ . '/../public/assets/img/items',
        'url'       => '/assets/img/items',
        'max_bytes' => 4 * 1024 * 1024, // 4MB
        'mimes'     => ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'],
    ],

    'pagination' => [
        'per_page' => 12,
    ],
];

return $settings;
