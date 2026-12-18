<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDOException;

/** Tabla Reservaciones: une un cliente con un evento. Aquí viven las reglas de la reservación. */
final class Reservacion
{
    public static function listar(string $q = ''): array
    {
        $sql = 'SELECT r.evento_id, r.cliente_id, r.fecha_reserva, e.nombre AS evento, e.fecha, e.ubicacion,
                       c.nombre AS cliente_nombre, c.apellido AS cliente_apellido
                FROM Reservaciones r
                JOIN Eventos e ON e.evento_id = r.evento_id
                JOIN Clientes c ON c.cliente_id = r.cliente_id
                WHERE LOCATE(?, CONCAT_WS(" ", e.nombre, c.nombre, c.apellido)) > 0
                ORDER BY e.fecha DESC, e.nombre, c.apellido, c.nombre';
        $st = Database::pdo()->prepare($sql);
        $st->execute([trim($q)]);
        return $st->fetchAll();
    }

    public static function buscar(int $eventoId, int $clienteId): ?array
    {
        $st = Database::pdo()->prepare(
            'SELECT r.evento_id, r.cliente_id, r.fecha_reserva, e.nombre AS evento, e.fecha,
                    c.nombre AS cliente_nombre, c.apellido AS cliente_apellido
             FROM Reservaciones r
             JOIN Eventos e ON e.evento_id = r.evento_id
             JOIN Clientes c ON c.cliente_id = r.cliente_id
             WHERE r.evento_id = ? AND r.cliente_id = ?'
        );
        $st->execute([$eventoId, $clienteId]);
        return $st->fetch() ?: null;
    }

    public static function deEvento(int $eventoId): array
    {
        $st = Database::pdo()->prepare(
            'SELECT c.cliente_id, c.nombre, c.apellido, c.email, r.fecha_reserva
             FROM Reservaciones r JOIN Clientes c ON c.cliente_id = r.cliente_id
             WHERE r.evento_id = ? ORDER BY c.apellido, c.nombre'
        );
        $st->execute([$eventoId]);
        return $st->fetchAll();
    }

    public static function deCliente(int $clienteId): array
    {
        $st = Database::pdo()->prepare(
            'SELECT e.evento_id, e.nombre, e.fecha, e.ubicacion, r.fecha_reserva
             FROM Reservaciones r JOIN Eventos e ON e.evento_id = r.evento_id
             WHERE r.cliente_id = ? ORDER BY e.fecha DESC'
        );
        $st->execute([$clienteId]);
        return $st->fetchAll();
    }

    public static function contar(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM Reservaciones')->fetchColumn();
    }

    /**
     * Reglas: el evento y el cliente deben existir, el evento no puede haber pasado
     * y el cliente no puede reservar dos veces el mismo evento.
     *
     * @return array<string,string> errores por campo ('_general' si no es de un campo); vacío si se guardó
     */
    public static function crear(int $eventoId, int $clienteId): array
    {
        $errores = [];
        $evento = $eventoId > 0 ? Evento::buscar($eventoId) : null;
        if ($evento === null) {
            $errores['evento_id'] = 'Selecciona un evento que exista.';
        } elseif ($evento['fecha'] < date('Y-m-d')) {
            $errores['evento_id'] = 'Ese evento ya pasó y no admite reservaciones.';
        }
        if ($clienteId <= 0 || Cliente::buscar($clienteId) === null) {
            $errores['cliente_id'] = 'Selecciona un cliente que exista.';
        }
        if ($errores) {
            return $errores;
        }

        try {
            $st = Database::pdo()->prepare('INSERT INTO Reservaciones (evento_id, cliente_id) VALUES (?, ?)');
            $st->execute([$eventoId, $clienteId]);
            return [];
        } catch (PDOException $e) {
            return match ($e->errorInfo[1] ?? 0) {
                1062 => ['_general' => 'Ese cliente ya tiene una reservación para ese evento.'],
                1452 => ['_general' => 'El evento o el cliente ya no existe.'],
                default => throw $e,
            };
        }
    }

    public static function eliminar(int $eventoId, int $clienteId): bool
    {
        $st = Database::pdo()->prepare('DELETE FROM Reservaciones WHERE evento_id = ? AND cliente_id = ?');
        $st->execute([$eventoId, $clienteId]);
        return $st->rowCount() > 0;
    }
}
