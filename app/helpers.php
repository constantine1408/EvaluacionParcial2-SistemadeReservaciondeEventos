<?php
declare(strict_types=1);

use App\Core\Url;

/** Escapa texto para HTML. Toda salida de datos del usuario pasa por aquí. */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $ruta = '/'): string
{
    return Url::a($ruta);
}

/** 2026-12-31 se muestra como 31/12/2026. */
function fecha_es(?string $iso): string
{
    if ($iso === null || $iso === '') {
        return '';
    }
    $f = DateTimeImmutable::createFromFormat('!Y-m-d', substr($iso, 0, 10));
    return $f ? $f->format('d/m/Y') : $iso;
}

/** Valor anterior de un campo del formulario, para no perder lo que la persona escribió. */
function viejo(array $datos, string $campo): string
{
    return e($datos[$campo] ?? '');
}

/** Estado de un evento según su fecha: [texto, clase de Bootstrap]. */
function estado_evento(string $fecha): array
{
    $dias = (int) (new DateTimeImmutable(date('Y-m-d')))->diff(new DateTimeImmutable($fecha))->format('%r%a');
    if ($dias < 0) {
        return ['Pasado', 'secondary'];
    }
    if ($dias <= (require __DIR__ . '/../config/config.php')['dias_proximo']) {
        return [$dias === 0 ? 'Hoy' : 'Próximo', 'warning'];
    }
    return ['Programado', 'primary'];
}

function clase_campo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? ' is-invalid' : '';
}

function mensaje_campo(array $errores, string $campo): string
{
    return isset($errores[$campo])
        ? '<div class="invalid-feedback" id="error-' . e($campo) . '">' . e($errores[$campo]) . '</div>'
        : '';
}
