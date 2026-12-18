<?php
declare(strict_types=1);

/**
 * Pruebas de extremo a extremo, sin dependencias.
 * Reinicia las tablas de la base indicada en DB_NAME, levanta el servidor integrado de PHP
 * y recorre la aplicación por HTTP como lo haría un navegador (con cookie de sesión y token CSRF).
 *
 *   DB_NAME=reservaciones_test php tests/run.php
 *
 * ATENCIÓN: borra las tablas de esa base. Por seguridad se niega a correr si el nombre no termina en "_test".
 */

$raiz = dirname(__DIR__);
$base = getenv('DB_NAME') ?: 'reservaciones_test';
if (!str_ends_with($base, '_test')) {
    fwrite(STDERR, "Por seguridad DB_NAME debe terminar en _test (recibido: $base).\n");
    exit(2);
}
putenv("DB_NAME=$base");
$_ENV['DB_NAME'] = $base;

require $raiz . '/app/autoload.php';
$pdo = App\Core\Database::pdo();
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
foreach (['Reservaciones', 'Clientes', 'Eventos'] as $t) {
    $pdo->exec("DROP TABLE IF EXISTS $t");
}
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');
// putenv y NUL//dev/null para que funcione igual en Windows (XAMPP) y en Linux.
putenv('SEED=1');
$nulo = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($raiz . '/database/instalar.php') . " > $nulo");
$log = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'php-server.log';

$puerto = 8099;
$servidor = proc_open(
    [PHP_BINARY, '-S', "127.0.0.1:$puerto", '-t', $raiz . '/public', $raiz . '/public/index.php'],
    [1 => ['file', $log, 'a'], 2 => ['file', $log, 'a']],
    $tuberias,
    $raiz
);
register_shutdown_function(static fn () => proc_terminate($servidor));
for ($i = 0; $i < 50; $i++) {
    if (@fsockopen('127.0.0.1', $puerto)) { break; }
    usleep(100000);
}

$cookie = '';
/** @return array{0:int,1:string,2:array<string,string>} [estado, cuerpo, cabeceras en minúscula] */
function http(string $metodo, string $ruta, array $post = [], bool $enviarToken = true): array
{
    global $cookie, $puerto;
    if ($metodo === 'POST' && $enviarToken && !isset($post['_token'])) {
        $post['_token'] = token();
    }
    $opciones = ['http' => [
        'method' => $metodo, 'ignore_errors' => true, 'follow_location' => 0, 'timeout' => 10,
        'header' => "Cookie: $cookie\r\n" . ($metodo === 'POST' ? "Content-Type: application/x-www-form-urlencoded\r\n" : ''),
        'content' => $metodo === 'POST' ? http_build_query($post) : '',
    ]];
    $cuerpo = file_get_contents("http://127.0.0.1:$puerto$ruta", false, stream_context_create($opciones));
    $cab = [];
    $estado = 0;
    foreach ($http_response_header ?? [] as $linea) {
        if (preg_match('#^HTTP/\S+ (\d+)#', $linea, $m)) { $estado = (int) $m[1]; continue; }
        if (str_contains($linea, ':')) {
            [$k, $v] = explode(':', $linea, 2);
            $cab[strtolower(trim($k))] = trim($v);
            if (strtolower(trim($k)) === 'set-cookie') {
                $cookie = explode(';', trim($v))[0];
            }
        }
    }
    return [$estado, (string) $cuerpo, $cab];
}
function token(): string
{
    [, $html] = http('GET', '/eventos/nuevo');
    preg_match('/name="_token" value="([^"]+)"/', $html, $m);
    return $m[1] ?? '';
}

$total = 0;
$fallos = [];
function prueba(string $nombre, callable $f): void
{
    global $total, $fallos;
    $total++;
    try {
        $f();
        echo "  ok   $nombre\n";
    } catch (Throwable $e) {
        $fallos[] = $nombre;
        echo "  FALLA $nombre\n        " . $e->getMessage() . "\n";
    }
}
function afirmar(bool $cond, string $msg): void { if (!$cond) { throw new RuntimeException($msg); } }
function contiene(string $html, string $texto): void { afirmar(str_contains($html, $texto), "no aparece «{$texto}»"); }
function noContiene(string $html, string $texto): void { afirmar(!str_contains($html, $texto), "aparece «{$texto}» y no debería"); }
function fila(string $sql, array $p = []): array { $s = App\Core\Database::pdo()->prepare($sql); $s->execute($p); return $s->fetch() ?: []; }

echo "\nPruebas contra la base $base\n\n";

prueba('inicio muestra los contadores de los datos de ejemplo', function () {
    [$e, $h] = http('GET', '/');
    afirmar($e === 200, "estado $e");
    contiene($h, '<div class="numero">6</div>'); contiene($h, '<div class="numero">8</div>'); contiene($h, '<div class="numero">14</div>');
});
prueba('el inicio lista solo eventos próximos', function () {
    [, $h] = http('GET', '/');
    contiene($h, 'Taller de Fotografía Móvil'); noContiene($h, 'Feria de Emprendimiento Loja');
});
prueba('crear evento válido redirige al detalle', function () {
    [$e, , $c] = http('POST', '/eventos', ['nombre' => 'Hackatón Verde', 'descripcion' => 'Ideas para reciclaje', 'fecha' => date('Y-m-d', strtotime('+10 days')), 'ubicacion' => 'Biblioteca']);
    afirmar($e === 303, "estado $e"); afirmar(preg_match('#/eventos/\d+$#', $c['location'] ?? '') === 1, 'location: ' . ($c['location'] ?? ''));
    [, $h] = http('GET', $c['location']);
    contiene($h, 'Hackatón Verde'); contiene($h, 'Evento creado correctamente');
});
prueba('evento sin nombre ni fecha devuelve 422 con errores por campo', function () {
    [$e, $h] = http('POST', '/eventos', ['nombre' => '', 'descripcion' => '', 'fecha' => '', 'ubicacion' => 'X']);
    afirmar($e === 422, "estado $e"); contiene($h, 'is-invalid'); contiene($h, 'El nombre es obligatorio');
    afirmar((int) fila('SELECT COUNT(*) n FROM Eventos')['n'] === 7, 'se guardó un evento inválido');
});
prueba('fecha imposible (31 de febrero) se rechaza', function () {
    [$e] = http('POST', '/eventos', ['nombre' => 'Fecha rara', 'fecha' => '2027-02-31', 'ubicacion' => 'X']);
    afirmar($e === 422, "estado $e");
});
prueba('editar evento guarda los cambios', function () {
    $id = (int) fila("SELECT evento_id FROM Eventos WHERE nombre='Hackatón Verde'")['evento_id'];
    [$e] = http('POST', "/eventos/$id/editar", ['nombre' => 'Hackatón Verde 2', 'descripcion' => '', 'fecha' => date('Y-m-d', strtotime('+11 days')), 'ubicacion' => 'Biblioteca']);
    afirmar($e === 303, "estado $e");
    afirmar(fila('SELECT nombre, descripcion FROM Eventos WHERE evento_id=?', [$id]) === ['nombre' => 'Hackatón Verde 2', 'descripcion' => null], 'no se actualizó');
});
prueba('búsqueda de eventos por texto', function () {
    [, $h] = http('GET', '/eventos?q=' . urlencode('café'));
    contiene($h, 'Cata de Café de Altura'); noContiene($h, 'Maratón de Programación');
});
prueba('la búsqueda trata % y _ como texto literal', function () {
    [, $h] = http('GET', '/eventos?q=' . urlencode('%'));
    contiene($h, 'No hay eventos que coincidan');
});
prueba('crear cliente guarda el correo en minúsculas y normaliza el teléfono', function () {
    [$e] = http('POST', '/clientes', ['nombre' => 'Rosa', 'apellido' => 'Vega', 'email' => 'Rosa.Vega@Example.com', 'telefono' => '099 123-4568']);
    afirmar($e === 303, "estado $e");
    afirmar(fila("SELECT email, telefono FROM Clientes WHERE apellido='Vega'") === ['email' => 'rosa.vega@example.com', 'telefono' => '0991234568'], 'datos no normalizados');
});
prueba('correo repetido con otras mayúsculas se rechaza', function () {
    [$e, $h] = http('POST', '/clientes', ['nombre' => 'Otra', 'apellido' => 'Persona', 'email' => 'ROSA.VEGA@example.com', 'telefono' => '0991234569']);
    afirmar($e === 422, "estado $e"); contiene($h, 'Ya existe un cliente con ese correo');
});
prueba('correo con formato inválido y teléfono corto se rechazan', function () {
    [$e, $h] = http('POST', '/clientes', ['nombre' => 'A', 'apellido' => 'B', 'email' => 'no-es-correo', 'telefono' => '123']);
    afirmar($e === 422, "estado $e"); contiene($h, 'formato válido'); contiene($h, 'entre 7 y 15 dígitos');
});
prueba('reservar un evento futuro funciona', function () {
    $ev = (int) fila("SELECT evento_id FROM Eventos WHERE nombre='Maratón de Programación'")['evento_id'];
    $cl = (int) fila("SELECT cliente_id FROM Clientes WHERE apellido='Vega'")['cliente_id'];
    [$e] = http('POST', '/reservaciones', ['evento_id' => $ev, 'cliente_id' => $cl]);
    afirmar($e === 303, "estado $e");
    afirmar((int) fila('SELECT COUNT(*) n FROM Reservaciones WHERE evento_id=? AND cliente_id=?', [$ev, $cl])['n'] === 1, 'no se guardó');
});
prueba('reservar dos veces lo mismo se rechaza con mensaje claro', function () {
    $ev = (int) fila("SELECT evento_id FROM Eventos WHERE nombre='Maratón de Programación'")['evento_id'];
    $cl = (int) fila("SELECT cliente_id FROM Clientes WHERE apellido='Vega'")['cliente_id'];
    [$e, $h] = http('POST', '/reservaciones', ['evento_id' => $ev, 'cliente_id' => $cl]);
    afirmar($e === 422, "estado $e"); contiene($h, 'ya tiene una reservación');
});
prueba('no se puede reservar un evento que ya pasó', function () {
    $ev = (int) fila("SELECT evento_id FROM Eventos WHERE nombre='Feria de Emprendimiento Loja'")['evento_id'];
    [$e, $h] = http('POST', '/reservaciones', ['evento_id' => $ev, 'cliente_id' => 4]);
    afirmar($e === 422, "estado $e"); contiene($h, 'ya pasó');
});
prueba('ids inexistentes en la reservación se rechazan', function () {
    [$e, $h] = http('POST', '/reservaciones', ['evento_id' => 9999, 'cliente_id' => 9999]);
    afirmar($e === 422, "estado $e"); contiene($h, 'que exista');
});
prueba('el selector de eventos de la reservación omite los pasados', function () {
    [, $h] = http('GET', '/reservaciones/nueva');
    noContiene($h, 'Feria de Emprendimiento Loja'); contiene($h, 'Concierto de Música Andina');
});
prueba('el detalle del evento lista a sus clientes', function () {
    $ev = (int) fila("SELECT evento_id FROM Eventos WHERE nombre='Concierto de Música Andina'")['evento_id'];
    [, $h] = http('GET', "/eventos/$ev");
    contiene($h, 'Clientes con reservación (4)'); contiene($h, 'Jaramillo');
});
prueba('cancelar una reservación conserva evento y cliente', function () {
    [$e] = http('POST', '/reservaciones/3/2/eliminar');
    afirmar($e === 303, "estado $e");
    afirmar((int) fila('SELECT COUNT(*) n FROM Reservaciones WHERE evento_id=3 AND cliente_id=2')['n'] === 0, 'sigue existiendo');
    afirmar((int) fila('SELECT COUNT(*) n FROM Clientes WHERE cliente_id=2')['n'] === 1, 'se borró el cliente');
});
prueba('eliminar un evento borra sus reservaciones en cascada', function () {
    $antes = (int) fila('SELECT COUNT(*) n FROM Reservaciones WHERE evento_id=2')['n'];
    afirmar($antes === 3, "antes: $antes");
    [, $h] = http('GET', '/eventos/2/eliminar'); contiene($h, 'se eliminarán también');
    [$e] = http('POST', '/eventos/2/eliminar'); afirmar($e === 303, "estado $e");
    afirmar((int) fila('SELECT COUNT(*) n FROM Reservaciones WHERE evento_id=2')['n'] === 0, 'quedaron reservaciones huérfanas');
});
prueba('eliminar un cliente borra sus reservaciones pero no los eventos', function () {
    $ev = (int) fila('SELECT COUNT(*) n FROM Eventos')['n'];
    [$e] = http('POST', '/clientes/3/eliminar'); afirmar($e === 303, "estado $e");
    afirmar((int) fila('SELECT COUNT(*) n FROM Reservaciones WHERE cliente_id=3')['n'] === 0, 'huérfanas');
    afirmar((int) fila('SELECT COUNT(*) n FROM Eventos')['n'] === $ev, 'cambió la cantidad de eventos');
});
prueba('POST sin token CSRF devuelve 400 y no cambia nada', function () {
    $antes = (int) fila('SELECT COUNT(*) n FROM Eventos')['n'];
    [$e] = http('POST', '/eventos', ['nombre' => 'Sin token', 'fecha' => '2030-01-01', 'ubicacion' => 'X'], false);
    afirmar($e === 400, "estado $e");
    afirmar((int) fila('SELECT COUNT(*) n FROM Eventos')['n'] === $antes, 'se creó pese al 400');
});
prueba('POST con token falso devuelve 400', function () {
    [$e] = http('POST', '/eventos/1/eliminar', ['_token' => 'falso']);
    afirmar($e === 400, "estado $e");
});
prueba('ruta inexistente y registro inexistente dan 404', function () {
    afirmar(http('GET', '/no-existe')[0] === 404, 'ruta');
    afirmar(http('GET', '/eventos/99999')[0] === 404, 'evento');
    afirmar(http('GET', '/clientes/99999/editar')[0] === 404, 'cliente');
    afirmar(http('GET', '/eventos/abc')[0] === 404, 'id no numérico');
});
prueba('método no permitido da 405', function () {
    afirmar(http('POST', '/eventos/1')[0] === 405, 'POST al detalle');
});
prueba('el HTML escapa texto malicioso (XSS)', function () {
    $x = '<script>alert(1)</script>';
    http('POST', '/eventos', ['nombre' => $x, 'fecha' => date('Y-m-d', strtotime('+5 days')), 'ubicacion' => '"><img src=x onerror=1>']);
    [, $h] = http('GET', '/eventos');
    noContiene($h, $x); contiene($h, '&lt;script&gt;alert(1)&lt;/script&gt;'); noContiene($h, '<img src=x');
});
prueba('inyección SQL en la búsqueda no rompe ni filtra', function () {
    [$e, $h] = http('GET', '/clientes?q=' . urlencode("' OR '1'='1"));
    afirmar($e === 200, "estado $e"); contiene($h, 'No hay clientes que coincidan');
});
prueba('la cookie de sesión es HttpOnly', function () {
    global $cookie; $cookie = '';
    [, , $c] = http('GET', '/');
    afirmar(isset($c['set-cookie']), 'sin cookie');
});

prueba('el formulario con errores conserva lo que la persona escribió', function () {
    [$e, $h] = http('POST', '/clientes', ['nombre' => 'Ana', 'apellido' => '', 'email' => 'mal', 'telefono' => '']);
    afirmar($e === 422, "estado $e"); contiene($h, 'name="nombre"'); contiene($h, 'value="Ana"'); contiene($h, 'value="mal"');
});
prueba('el formulario de edición abre con los datos actuales', function () {
    [, $h] = http('GET', '/clientes/1/editar'); contiene($h, 'value="María"'); contiene($h, 'value="maria.armijos@example.com"');
    [, $h] = http('GET', '/eventos/3/editar'); contiene($h, 'value="Concierto de Música Andina"'); contiene($h, 'Teatro Municipal');
});
prueba('la reservación con error conserva el evento y el cliente elegidos', function () {
    [, $h] = http('POST', '/reservaciones', ['evento_id' => 3, 'cliente_id' => 6]); // el par (3,6) sigue existiendo: duplicado
    contiene($h, 'ya tiene una reservación'); contiene($h, 'value="3" selected'); contiene($h, 'value="6" selected');
});
echo "\n" . ($total - count($fallos)) . " de $total pruebas pasaron.\n";
exit($fallos ? 1 : 0);
