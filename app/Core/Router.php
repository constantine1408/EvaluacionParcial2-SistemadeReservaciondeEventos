<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{string, string, array{string, string}}> */
    private array $rutas = [];

    public function get(string $patron, array $accion): void
    {
        $this->rutas[] = ['GET', $patron, $accion];
    }

    public function post(string $patron, array $accion): void
    {
        $this->rutas[] = ['POST', $patron, $accion];
    }

    public function despachar(string $metodo, string $uri): void
    {
        $ruta = rawurldecode((string) parse_url($uri, PHP_URL_PATH));
        $base = Url::base();
        if ($base !== '' && str_starts_with($ruta, $base)) {
            $ruta = substr($ruta, strlen($base));
        }
        $ruta = '/' . trim($ruta, '/');

        $rutaExiste = false;
        foreach ($this->rutas as [$m, $patron, [$clase, $metodoControlador]]) {
            $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $patron) . '$#';
            if (!preg_match($regex, $ruta, $coincidencias)) {
                continue;
            }
            $rutaExiste = true;
            if ($m !== $metodo) {
                continue;
            }
            $parametros = array_map('intval', array_filter($coincidencias, 'is_string', ARRAY_FILTER_USE_KEY));
            (new $clase())->$metodoControlador(...array_values($parametros));
            return;
        }

        if ($rutaExiste) {
            http_response_code(405);
            header('Allow: GET, POST');
            View::render('error', ['titulo' => 'Método no permitido', 'mensaje' => 'Esa acción no admite este tipo de solicitud.', 'codigo' => 405], 405);
            return;
        }
        View::render('error', ['titulo' => 'No encontrado', 'mensaje' => 'La página que buscas no existe.', 'codigo' => 404], 404);
    }
}
