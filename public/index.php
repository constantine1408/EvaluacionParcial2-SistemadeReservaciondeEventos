<?php
declare(strict_types=1);

// Con el servidor integrado de PHP (php -S) los archivos reales (css, js, imágenes) se sirven solos.
if (PHP_SAPI === 'cli-server') {
    $archivo = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($archivo)) {
        return false;
    }
}

require __DIR__ . '/../app/autoload.php';

use App\Controllers\ClientesController;
use App\Controllers\EventosController;
use App\Controllers\InicioController;
use App\Controllers\ReservacionesController;
use App\Core\Router;
use App\Core\View;

date_default_timezone_set((require __DIR__ . '/../config/config.php')['zona_horaria']);

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

$router = new Router();

$router->get('/', [InicioController::class, 'index']);

$router->get('/eventos', [EventosController::class, 'index']);
$router->get('/eventos/nuevo', [EventosController::class, 'nuevo']);
$router->post('/eventos', [EventosController::class, 'guardar']);
$router->get('/eventos/{id}', [EventosController::class, 'detalle']);
$router->get('/eventos/{id}/editar', [EventosController::class, 'editar']);
$router->post('/eventos/{id}/editar', [EventosController::class, 'actualizar']);
$router->get('/eventos/{id}/eliminar', [EventosController::class, 'confirmarBorrado']);
$router->post('/eventos/{id}/eliminar', [EventosController::class, 'eliminar']);

$router->get('/clientes', [ClientesController::class, 'index']);
$router->get('/clientes/nuevo', [ClientesController::class, 'nuevo']);
$router->post('/clientes', [ClientesController::class, 'guardar']);
$router->get('/clientes/{id}', [ClientesController::class, 'detalle']);
$router->get('/clientes/{id}/editar', [ClientesController::class, 'editar']);
$router->post('/clientes/{id}/editar', [ClientesController::class, 'actualizar']);
$router->get('/clientes/{id}/eliminar', [ClientesController::class, 'confirmarBorrado']);
$router->post('/clientes/{id}/eliminar', [ClientesController::class, 'eliminar']);

$router->get('/reservaciones', [ReservacionesController::class, 'index']);
$router->get('/reservaciones/nueva', [ReservacionesController::class, 'nueva']);
$router->post('/reservaciones', [ReservacionesController::class, 'guardar']);
$router->get('/reservaciones/{evento}/{cliente}/eliminar', [ReservacionesController::class, 'confirmarBorrado']);
$router->post('/reservaciones/{evento}/{cliente}/eliminar', [ReservacionesController::class, 'eliminar']);

try {
    $router->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $error) {
    // El detalle técnico va al registro del servidor; la persona ve un mensaje general.
    error_log((string) $error);
    View::render('error', [
        'titulo' => 'Error del servidor',
        'mensaje' => 'Algo falló al procesar la solicitud. Comprueba que la base de datos esté encendida e inténtalo de nuevo.',
        'codigo' => 500,
    ], 500);
}
