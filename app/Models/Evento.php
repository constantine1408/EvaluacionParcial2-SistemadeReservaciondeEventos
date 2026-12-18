<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Validar;

/** Tabla Eventos: consultas y reglas de validación. No sabe nada de HTML ni de HTTP. */
final class Evento
{
    private const COLUMNAS = 'evento_id, nombre, descripcion, fecha, ubicacion';

    /** Lista con la cantidad de reservaciones de cada evento. El texto buscado se trata literal. */
    public static function listar(string $q = ''): array
    {
        $sql = 'SELECT e.evento_id, e.nombre, e.descripcion, e.fecha, e.ubicacion, COUNT(r.cliente_id) AS reservaciones
                FROM Eventos e LEFT JOIN Reservaciones r ON r.evento_id = e.evento_id
                WHERE LOCATE(?, CONCAT_WS(" ", e.nombre, e.ubicacion)) > 0
                GROUP BY e.evento_id ORDER BY e.fecha DESC, e.evento_id DESC';
        $st = Database::pdo()->prepare($sql);
        $st->execute([trim($q)]);
        return $st->fetchAll();
    }

    public static function proximos(int $limite = 5): array
    {
        $st = Database::pdo()->prepare(
            'SELECT e.evento_id, e.nombre, e.fecha, e.ubicacion, COUNT(r.cliente_id) AS reservaciones
             FROM Eventos e LEFT JOIN Reservaciones r ON r.evento_id = e.evento_id
             WHERE e.fecha >= ? GROUP BY e.evento_id ORDER BY e.fecha, e.evento_id LIMIT ' . (int) $limite
        );
        $st->execute([date('Y-m-d')]);
        return $st->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT ' . self::COLUMNAS . ' FROM Eventos WHERE evento_id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function contar(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM Eventos')->fetchColumn();
    }

    public static function crear(array $d): int
    {
        $st = Database::pdo()->prepare('INSERT INTO Eventos (nombre, descripcion, fecha, ubicacion) VALUES (?, ?, ?, ?)');
        $st->execute([$d['nombre'], $d['descripcion'] ?: null, $d['fecha'], $d['ubicacion']]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function actualizar(int $id, array $d): bool
    {
        $st = Database::pdo()->prepare('UPDATE Eventos SET nombre = ?, descripcion = ?, fecha = ?, ubicacion = ? WHERE evento_id = ?');
        $st->execute([$d['nombre'], $d['descripcion'] ?: null, $d['fecha'], $d['ubicacion'], $id]);
        return $st->rowCount() > 0 || self::buscar($id) !== null;
    }

    public static function eliminar(int $id): bool
    {
        $st = Database::pdo()->prepare('DELETE FROM Eventos WHERE evento_id = ?');
        $st->execute([$id]);
        return $st->rowCount() > 0;
    }

    /** @return array{0: array<string,string>, 1: array<string,string>} [datos limpios, errores por campo] */
    public static function validar(array $entrada): array
    {
        $d = [];
        foreach (['nombre', 'descripcion', 'fecha', 'ubicacion'] as $campo) {
            $d[$campo] = trim((string) ($entrada[$campo] ?? ''));
        }
        $errores = [];
        Validar::texto($errores, 'nombre', $d['nombre'], 'El nombre', 150);
        Validar::texto($errores, 'descripcion', $d['descripcion'], 'La descripción', 500, false);
        Validar::fecha($errores, 'fecha', $d['fecha'], 'La fecha');
        Validar::texto($errores, 'ubicacion', $d['ubicacion'], 'La ubicación', 150);
        return [$d, $errores];
    }
}
