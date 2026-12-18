<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Validar;
use PDOException;

/** Tabla Clientes. El correo es único sin distinguir mayúsculas (lo garantiza el índice único de la base). */
final class Cliente
{
    private const COLUMNAS = 'cliente_id, nombre, apellido, email, telefono';

    public static function listar(string $q = ''): array
    {
        $sql = 'SELECT c.cliente_id, c.nombre, c.apellido, c.email, c.telefono, COUNT(r.evento_id) AS reservaciones
                FROM Clientes c LEFT JOIN Reservaciones r ON r.cliente_id = c.cliente_id
                WHERE LOCATE(?, CONCAT_WS(" ", c.nombre, c.apellido, c.email)) > 0
                GROUP BY c.cliente_id ORDER BY c.apellido, c.nombre, c.cliente_id';
        $st = Database::pdo()->prepare($sql);
        $st->execute([trim($q)]);
        return $st->fetchAll();
    }

    public static function todosParaSelector(): array
    {
        return Database::pdo()->query('SELECT cliente_id, nombre, apellido FROM Clientes ORDER BY apellido, nombre')->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT ' . self::COLUMNAS . ' FROM Clientes WHERE cliente_id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function contar(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM Clientes')->fetchColumn();
    }

    /** @return array<string,string> errores por campo; vacío si se guardó */
    public static function crear(array $d, ?int &$idNuevo = null): array
    {
        try {
            $st = Database::pdo()->prepare('INSERT INTO Clientes (nombre, apellido, email, telefono) VALUES (?, ?, ?, ?)');
            $st->execute([$d['nombre'], $d['apellido'], $d['email'], $d['telefono']]);
            $idNuevo = (int) Database::pdo()->lastInsertId();
            return [];
        } catch (PDOException $e) {
            return self::traducir($e);
        }
    }

    /** @return array<string,string> */
    public static function actualizar(int $id, array $d): array
    {
        try {
            $st = Database::pdo()->prepare('UPDATE Clientes SET nombre = ?, apellido = ?, email = ?, telefono = ? WHERE cliente_id = ?');
            $st->execute([$d['nombre'], $d['apellido'], $d['email'], $d['telefono'], $id]);
            return [];
        } catch (PDOException $e) {
            return self::traducir($e);
        }
    }

    public static function eliminar(int $id): bool
    {
        $st = Database::pdo()->prepare('DELETE FROM Clientes WHERE cliente_id = ?');
        $st->execute([$id]);
        return $st->rowCount() > 0;
    }

    private static function traducir(PDOException $e): array
    {
        if (($e->errorInfo[1] ?? 0) === 1062) {
            return ['email' => 'Ya existe un cliente con ese correo.'];
        }
        throw $e;
    }

    /** @return array{0: array<string,string>, 1: array<string,string>} */
    public static function validar(array $entrada): array
    {
        $d = [
            'nombre' => trim((string) ($entrada['nombre'] ?? '')),
            'apellido' => trim((string) ($entrada['apellido'] ?? '')),
            'email' => mb_strtolower(trim((string) ($entrada['email'] ?? ''))),
            // Se guardan solo los dígitos y un + inicial: "099 123-4567" queda "0991234567".
            'telefono' => preg_replace('/[\s\-().]/', '', trim((string) ($entrada['telefono'] ?? ''))),
        ];
        $errores = [];
        Validar::texto($errores, 'nombre', $d['nombre'], 'El nombre', 100);
        Validar::texto($errores, 'apellido', $d['apellido'], 'El apellido', 100);
        Validar::texto($errores, 'email', $d['email'], 'El correo', 150);
        if (!isset($errores['email']) && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = 'El correo no tiene un formato válido.';
        }
        if ($d['telefono'] === '') {
            $errores['telefono'] = 'El teléfono es obligatorio.';
        } elseif (!preg_match('/^\+?\d{7,15}$/', $d['telefono'])) {
            $errores['telefono'] = 'El teléfono debe tener entre 7 y 15 dígitos.';
        }
        return [$d, $errores];
    }
}
