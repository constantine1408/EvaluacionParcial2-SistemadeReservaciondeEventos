<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Models\Cliente;
use App\Models\Reservacion;

final class ClientesController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $this->vista('clientes/index', ['titulo' => 'Clientes', 'seccion' => 'clientes', 'clientes' => Cliente::listar($q), 'q' => $q]);
    }

    public function nuevo(): void
    {
        $this->formulario([], [], 'Nuevo cliente', '/clientes');
    }

    public function guardar(): void
    {
        $this->verificarCsrf();
        [$datos, $errores] = Cliente::validar($_POST);
        if (!$errores) {
            $id = null;
            $errores = Cliente::crear($datos, $id);
            if (!$errores) {
                Flash::ok('Cliente creado correctamente.');
                $this->redirigir("/clientes/$id");
            }
        }
        $this->formulario($datos, $errores, 'Nuevo cliente', '/clientes', 422);
    }

    public function detalle(int $id): void
    {
        $cliente = Cliente::buscar($id) ?? $this->noEncontrado('El cliente');
        $this->vista('clientes/detalle', [
            'titulo' => $cliente['nombre'] . ' ' . $cliente['apellido'],
            'seccion' => 'clientes',
            'cliente' => $cliente,
            'reservaciones' => Reservacion::deCliente($id),
        ]);
    }

    public function editar(int $id): void
    {
        $cliente = Cliente::buscar($id) ?? $this->noEncontrado('El cliente');
        $this->formulario($cliente, [], 'Editar cliente', "/clientes/$id/editar");
    }

    public function actualizar(int $id): void
    {
        $this->verificarCsrf();
        Cliente::buscar($id) ?? $this->noEncontrado('El cliente');
        [$datos, $errores] = Cliente::validar($_POST);
        if (!$errores) {
            $errores = Cliente::actualizar($id, $datos);
            if (!$errores) {
                Flash::ok('Cliente actualizado correctamente.');
                $this->redirigir("/clientes/$id");
            }
        }
        $this->formulario($datos, $errores, 'Editar cliente', "/clientes/$id/editar", 422);
    }

    public function confirmarBorrado(int $id): void
    {
        $cliente = Cliente::buscar($id) ?? $this->noEncontrado('El cliente');
        $this->vista('clientes/borrar', [
            'titulo' => 'Eliminar cliente',
            'seccion' => 'clientes',
            'cliente' => $cliente,
            'reservaciones' => count(Reservacion::deCliente($id)),
        ]);
    }

    public function eliminar(int $id): void
    {
        $this->verificarCsrf();
        Cliente::eliminar($id) ?: $this->noEncontrado('El cliente');
        Flash::ok('Cliente eliminado correctamente.');
        $this->redirigir('/clientes');
    }

    private function formulario(array $datos, array $errores, string $titulo, string $accion, int $estado = 200): void
    {
        $this->vista('clientes/formulario', [
            'titulo' => $titulo, 'seccion' => 'clientes', 'datos' => $datos, 'errores' => $errores, 'accion' => $accion,
        ], $estado);
    }
}
