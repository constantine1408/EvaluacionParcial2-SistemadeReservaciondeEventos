<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Cliente;
use App\Models\Evento;
use App\Models\Reservacion;

final class InicioController extends Controller
{
    public function index(): void
    {
        $this->vista('inicio', [
            'titulo' => 'Inicio',
            'seccion' => 'inicio',
            'totalEventos' => Evento::contar(),
            'totalClientes' => Cliente::contar(),
            'totalReservaciones' => Reservacion::contar(),
            'proximos' => Evento::proximos(5),
        ]);
    }
}
