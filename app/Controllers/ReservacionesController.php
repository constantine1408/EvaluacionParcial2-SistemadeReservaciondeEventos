<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Models\Cliente;
use App\Models\Evento;
use App\Models\Reservacion;

final class ReservacionesController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $this->vista('reservaciones/index', [
            'titulo' => 'Reservaciones', 'seccion' => 'reservaciones', 'reservaciones' => Reservacion::listar($q), 'q' => $q,
        ]);
    }

    public function nueva(): void
    {
        // Desde la ficha de un evento o de un cliente se llega con ese dato ya elegido.
        $this->formulario([
            'evento_id' => (string) (int) ($_GET['evento_id'] ?? 0) ?: '',
            'cliente_id' => (string) (int) ($_GET['cliente_id'] ?? 0) ?: '',
        ], []);
    }

    public function guardar(): void
    {
        $this->verificarCsrf();
        $eventoId = (int) ($_POST['evento_id'] ?? 0);
        $clienteId = (int) ($_POST['cliente_id'] ?? 0);
        $errores = Reservacion::crear($eventoId, $clienteId);
        if ($errores) {
            $this->formulario(['evento_id' => (string) $eventoId, 'cliente_id' => (string) $clienteId], $errores, 422);
            return;
        }
        Flash::ok('Reservación registrada correctamente.');
        $this->redirigir('/reservaciones');
    }

    public function confirmarBorrado(int $eventoId, int $clienteId): void
    {
        $reservacion = Reservacion::buscar($eventoId, $clienteId) ?? $this->noEncontrado('La reservación');
        $this->vista('reservaciones/borrar', ['titulo' => 'Cancelar reservación', 'seccion' => 'reservaciones', 'reservacion' => $reservacion]);
    }

    public function eliminar(int $eventoId, int $clienteId): void
    {
        $this->verificarCsrf();
        Reservacion::eliminar($eventoId, $clienteId) ?: $this->noEncontrado('La reservación');
        Flash::ok('Reservación cancelada correctamente.');
        $this->redirigir('/reservaciones');
    }

    private function formulario(array $datos, array $errores, int $estado = 200): void
    {
        $this->vista('reservaciones/formulario', [
            'titulo' => 'Nueva reservación',
            'seccion' => 'reservaciones',
            'datos' => $datos,
            'errores' => $errores,
            // Solo los eventos que aún no pasaron se pueden reservar.
            'eventos' => array_values(array_filter(Evento::listar(), static fn ($e) => $e['fecha'] >= date('Y-m-d'))),
            'clientes' => Cliente::todosParaSelector(),
        ], $estado);
    }
}
