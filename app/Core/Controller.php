<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function vista(string $nombre, array $datos = [], int $estado = 200): void
    {
        View::render($nombre, $datos, $estado);
    }

    protected function redirigir(string $ruta): never
    {
        header('Location: ' . url($ruta), true, 303);
        exit;
    }

    /** Todo POST debe traer el token del formulario. Sin él, la petición se rechaza antes de tocar los datos. */
    protected function verificarCsrf(): void
    {
        if (!Csrf::valido($_POST['_token'] ?? null)) {
            $this->vista('error', [
                'titulo' => 'Solicitud no válida',
                'mensaje' => 'El formulario expiró o no es válido. Vuelve a la página anterior y envíalo de nuevo.',
                'codigo' => 400,
            ], 400);
            exit;
        }
    }

    protected function noEncontrado(string $que = 'La página'): never
    {
        $this->vista('error', [
            'titulo' => 'No encontrado',
            'mensaje' => "$que que buscas no existe o ya fue eliminado.",
            'codigo' => 404,
        ], 404);
        exit;
    }
}
