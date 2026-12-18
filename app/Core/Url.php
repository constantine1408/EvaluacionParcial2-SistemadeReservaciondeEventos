<?php
declare(strict_types=1);

namespace App\Core;

/** Resuelve la carpeta base para que la aplicación funcione en la raíz o dentro de htdocs/Reservaciones/public. */
final class Url
{
    public static function base(): string
    {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        return $dir === '/' || $dir === '.' ? '' : rtrim($dir, '/');
    }

    public static function a(string $ruta): string
    {
        return self::base() . '/' . ltrim($ruta, '/');
    }
}
