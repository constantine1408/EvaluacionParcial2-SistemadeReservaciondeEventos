<?php
declare(strict_types=1);

/**
 * Crea las tablas y, si la base está vacía, carga datos de ejemplo.
 * Uso: php database/instalar.php            (con datos de ejemplo)
 *      SEED=0 php database/instalar.php     (solo las tablas)
 * Es seguro ejecutarlo más de una vez: no borra ni duplica nada.
 */

require __DIR__ . '/../app/autoload.php';

use App\Core\Database;

$cfg = require __DIR__ . '/../config/config.php';
date_default_timezone_set($cfg['zona_horaria']);

$pdo = Database::pdo();
foreach (array_filter(array_map('trim', explode(';', file_get_contents(__DIR__ . '/schema.sql')))) as $sentencia) {
    $pdo->exec($sentencia);
}
echo "Tablas listas.\n";

if (getenv('SEED') === '0') {
    exit(0);
}
if ((int) $pdo->query('SELECT COUNT(*) FROM Eventos')->fetchColumn() > 0) {
    echo "La base ya tiene datos; no se cargó el ejemplo.\n";
    exit(0);
}

// Las fechas son relativas a hoy para que siempre haya eventos próximos y uno ya pasado.
$dia = static fn (int $mas): string => date('Y-m-d', strtotime(($mas >= 0 ? "+$mas" : (string) $mas) . ' days'));

$eventos = [
    ['Feria de Emprendimiento Loja', 'Stands de emprendedores locales, charlas cortas y ronda de contactos.', $dia(-12), 'Casa de la Cultura, Loja'],
    ['Taller de Fotografía Móvil', 'Composición, luz natural y edición básica con el celular.', $dia(2), 'Laboratorio 3, UNIANDES'],
    ['Concierto de Música Andina', 'Presentación de agrupaciones de la región con entrada por reservación.', $dia(9), 'Teatro Municipal'],
    ['Conferencia de Ciberseguridad', 'Buenas prácticas de seguridad para pymes, con casos reales.', $dia(16), 'Auditorio Principal'],
    ['Cata de Café de Altura', 'Degustación guiada de cafés de Loja y Zamora.', $dia(23), 'Café Cultural Plaza Central'],
    ['Maratón de Programación', 'Equipos de tres personas resuelven problemas durante seis horas.', $dia(37), 'Edificio de Sistemas, aula magna'],
];
$st = $pdo->prepare('INSERT INTO Eventos (nombre, descripcion, fecha, ubicacion) VALUES (?, ?, ?, ?)');
foreach ($eventos as $e) {
    $st->execute($e);
}

$clientes = [
    ['María', 'Armijos', 'maria.armijos@example.com', '0991234567'],
    ['Carlos', 'Jaramillo', 'carlos.jaramillo@example.com', '0987654321'],
    ['Lucía', 'Ordóñez', 'lucia.ordonez@example.com', '072570123'],
    ['Andrés', 'Cueva', 'andres.cueva@example.com', '0998877665'],
    ['Paola', 'Salinas', 'paola.salinas@example.com', '0981122334'],
    ['Diego', 'Granda', 'diego.granda@example.com', '0974455667'],
    ['Valeria', 'Pardo', 'valeria.pardo@example.com', '0963344556'],
    ['Esteban', 'Luzuriaga', 'esteban.luzuriaga@example.com', '0955566778'],
];
$st = $pdo->prepare('INSERT INTO Clientes (nombre, apellido, email, telefono) VALUES (?, ?, ?, ?)');
foreach ($clientes as $c) {
    $st->execute($c);
}

// [evento_id, cliente_id]: el evento 1 es el pasado.
$reservas = [[1, 1], [1, 2], [1, 5], [2, 1], [2, 3], [2, 4], [3, 2], [3, 3], [3, 6], [3, 7], [4, 4], [4, 8], [5, 5], [6, 6]];
$st = $pdo->prepare('INSERT INTO Reservaciones (evento_id, cliente_id) VALUES (?, ?)');
foreach ($reservas as $r) {
    $st->execute($r);
}
echo "Datos de ejemplo: " . count($eventos) . " eventos, " . count($clientes) . " clientes, " . count($reservas) . " reservaciones.\n";
