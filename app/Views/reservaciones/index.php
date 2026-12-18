<div class="titulo-pagina">
    <div><h1>Reservaciones</h1><p>Busca por evento o por cliente.</p></div>
    <a class="btn btn-primary" href="<?= e(url('/reservaciones/nueva')) ?>">Nueva reservación</a>
</div>

<form class="row g-2 mb-3" method="get" action="<?= e(url('/reservaciones')) ?>" role="search">
    <div class="col"><label class="visually-hidden" for="q">Buscar reservaciones</label>
        <input class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="Evento o cliente"></div>
    <div class="col-auto"><button class="btn btn-outline-primary" type="submit">Buscar</button></div>
    <?php if ($q !== ''): ?><div class="col-auto"><a class="btn btn-link" href="<?= e(url('/reservaciones')) ?>">Limpiar</a></div><?php endif; ?>
</form>

<?php if (!$reservaciones): ?>
    <p class="vacio"><?= $q !== '' ? 'No hay reservaciones que coincidan con la búsqueda.' : 'Todavía no hay reservaciones.' ?></p>
<?php else: ?>
    <p class="ayuda mb-2"><?= count($reservaciones) ?> <?= count($reservaciones) === 1 ? 'reservación' : 'reservaciones' ?></p>
    <div class="table-responsive">
        <table class="table tabla-apilada">
            <caption class="visually-hidden">Listado de reservaciones</caption>
            <thead><tr><th scope="col">Evento</th><th scope="col">Fecha del evento</th><th scope="col">Cliente</th><th scope="col">Reservó el</th><th scope="col">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($reservaciones as $r): $cliente = $r['cliente_nombre'] . ' ' . $r['cliente_apellido']; ?>
                <tr>
                    <td data-label="Evento"><a class="fw-semibold" href="<?= e(url('/eventos/' . $r['evento_id'])) ?>"><?= e($r['evento']) ?></a></td>
                    <td data-label="Fecha del evento" class="text-nowrap"><?= e(fecha_es($r['fecha'])) ?></td>
                    <td data-label="Cliente"><a href="<?= e(url('/clientes/' . $r['cliente_id'])) ?>"><?= e($cliente) ?></a></td>
                    <td data-label="Reservó el" class="text-nowrap"><?= e(fecha_es($r['fecha_reserva'])) ?></td>
                    <td data-label="Acciones"><a class="btn btn-outline-danger btn-sm" href="<?= e(url('/reservaciones/' . $r['evento_id'] . '/' . $r['cliente_id'] . '/eliminar')) ?>" aria-label="Cancelar la reservación de <?= e($cliente) ?> en <?= e($r['evento']) ?>">Cancelar</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
