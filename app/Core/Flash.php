<?php
declare(strict_types=1);

namespace App\Core;

/** Mensaje que se muestra una sola vez después de una redirección. */
final class Flash
{
    public static function ok(string $mensaje): void
    {
        $_SESSION['_flash'] = ['tipo' => 'success', 'texto' => $mensaje];
    }

    public static function error(string $mensaje): void
    {
        $_SESSION['_flash'] = ['tipo' => 'danger', 'texto' => $mensaje];
    }

    public static function tomar(): ?array
    {
        $flash = $_SESSION['_flash'] ?? null;
        unset($_SESSION['_flash']);
        return $flash;
    }
}
