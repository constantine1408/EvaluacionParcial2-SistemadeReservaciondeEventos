<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Models\Evento;
use App\Models\Reservacion;

/** Recibe las peticiones de /eventos, valida con el modelo y elige la vista o la redirección. */
final class EventosController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $this->vista('eventos/index', ['titulo' => 'Eventos', 'seccion' => 'eventos', 'eventos' => Evento::listar($q), 'q' => $q]);
    }

    public function nuevo(): void
    {
        $this->formulario([], [], 'Nuevo evento', '/eventos');
    }

    public function guardar(): void
    {
        $this->verificarCsrf();
        [$datos, $errores] = Evento::validar($_POST);
        if ($errores) {
            $this->formulario($datos, $errores, 'Nuevo evento', '/eventos', 422);
            return;
        }
        $id = Evento::crear($datos);
        Flash::ok('Evento creado correctamente.');
        $this->redirigir("/eventos/$id");
    }

    public function detalle(int $id): void
    {
        $evento = Evento::buscar($id) ?? $this->noEncontrado('El evento');
        $this->vista('eventos/detalle', [
            'titulo' => $evento['nombre'],
            'seccion' => 'eventos',
            'evento' => $evento,
            'asistentes' => Reservacion::deEvento($id),
        ]);
    }

    public function editar(int $id): void
    {
        $evento = Evento::buscar($id) ?? $this->noEncontrado('El evento');
        $this->formulario($evento, [], 'Editar evento', "/eventos/$id/editar");
    }

    public function actualizar(int $id): void
    {
        $this->verificarCsrf();
        Evento::buscar($id) ?? $this->noEncontrado('El evento');
        [$datos, $errores] = Evento::validar($_POST);
        if ($errores) {
            $this->formulario($datos, $errores, 'Editar evento', "/eventos/$id/editar", 422);
            return;
        }
        Evento::actualizar($id, $datos);
        Flash::ok('Evento actualizado correctamente.');
        $this->redirigir("/eventos/$id");
    }

    public function confirmarBorrado(int $id): void
    {
        $evento = Evento::buscar($id) ?? $this->noEncontrado('El evento');
        $this->vista('eventos/borrar', [
            'titulo' => 'Eliminar evento',
            'seccion' => 'eventos',
            'evento' => $evento,
            'reservaciones' => count(Reservacion::deEvento($id)),
        ]);
    }

    public function eliminar(int $id): void
    {
        $this->verificarCsrf();
        Evento::eliminar($id) ?: $this->noEncontrado('El evento');
        Flash::ok('Evento eliminado correctamente.');
        $this->redirigir('/eventos');
    }

    private function formulario(array $datos, array $errores, string $titulo, string $accion, int $estado = 200): void
    {
        $this->vista('eventos/formulario', [
            'titulo' => $titulo, 'seccion' => 'eventos', 'datos' => $datos, 'errores' => $errores, 'accion' => $accion,
        ], $estado);
    }
}
