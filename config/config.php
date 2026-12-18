<?php
declare(strict_types=1);

// Valores por defecto pensados para XAMPP o un MySQL local. Docker los sobrescribe con variables de entorno.
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'reservaciones',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ],
    'zona_horaria' => getenv('APP_TZ') ?: 'America/Guayaquil',
    // Con 3 días o menos para el evento se muestra como "próximo".
    'dias_proximo' => 3,
];
