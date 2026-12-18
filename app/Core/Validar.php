<?php
declare(strict_types=1);

namespace App\Core;

use DateTimeImmutable;

/** Reglas de validación compartidas por los modelos. Cada una agrega su mensaje a $errores[campo]. */
final class Validar
{
    public static function texto(array &$errores, string $campo, string $valor, string $etiqueta, int $max, bool $obligatorio = true): void
    {
        if ($valor === '') {
            if ($obligatorio) {
                $errores[$campo] = "$etiqueta es obligatorio.";
            }
            return;
        }
        if (mb_strlen($valor) > $max) {
            $errores[$campo] = "$etiqueta no puede superar los $max caracteres.";
        }
    }

    public static function fecha(array &$errores, string $campo, string $valor, string $etiqueta): void
    {
        if ($valor === '') {
            $errores[$campo] = "$etiqueta es obligatoria.";
            return;
        }
        $f = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
        if (!$f || $f->format('Y-m-d') !== $valor) {
            $errores[$campo] = "$etiqueta no es una fecha válida.";
        }
    }
}
