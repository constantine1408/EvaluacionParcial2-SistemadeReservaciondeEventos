<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $vista, array $datos = [], int $estado = 200): void
    {
        http_response_code($estado);
        $flash = Flash::tomar();
        $contenido = self::capturar($vista, $datos);
        $titulo = $datos['titulo'] ?? 'Reservación de eventos';
        $seccion = $datos['seccion'] ?? '';
        require __DIR__ . '/../Views/layout.php';
    }

    /** Los nombres internos llevan guiones bajos para no chocar con las variables que reciben las vistas (p. ej. $datos). */
    private static function capturar(string $__vista, array $__variables): string
    {
        extract($__variables, EXTR_SKIP);
        ob_start();
        require __DIR__ . '/../Views/' . $__vista . '.php';
        return (string) ob_get_clean();
    }
}
