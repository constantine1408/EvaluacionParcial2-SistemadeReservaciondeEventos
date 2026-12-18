<?php
declare(strict_types=1);

namespace App\Core;

/** Token por sesión que cada formulario POST debe devolver. Evita que otra página envíe formularios en nombre del usuario. */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_token'];
    }

    public static function campo(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function valido(?string $recibido): bool
    {
        return is_string($recibido) && $recibido !== '' && hash_equals(self::token(), $recibido);
    }
}
