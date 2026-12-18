<div class="titulo-pagina">
    <div><h1>Eventos</h1><p>Busca un evento por nombre o ubicación.</p></div>
    <a class="btn btn-primary" href="<?= e(url('/eventos/nuevo')) ?>">Nuevo evento</a>
</div>

<form class="row g-2 mb-3" method="get" action="<?= e(url('/eventos')) ?>" role="search">
    <div class="col"><label class="visually-hidden" for="q">Buscar eventos</label>
        <input class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="Nombre o ubicación"></div>
    <div class="col-auto"><button class="btn btn-outline-primary" type="submit">Buscar</button></div>
    <?php if ($q !== ''): ?><div class="col-auto"><a class="btn btn-link" href="<?= e(url('/eventos')) ?>">Limpiar</a></div><?php endif; ?>
</form>

<?php if (!$eventos): ?>
    <p class="vacio"><?= $q !== '' ? 'No hay eventos que coincidan con la búsqueda.' : 'Todavía no hay eventos registrados.' ?></p>
<?php else: ?>
    <p class="ayuda mb-2"><?= count($eventos) ?> <?= count($eventos) === 1 ? 'evento' : 'eventos' ?></p>
    <div class="table-responsive">
        <table class="table tabla-apilada">
            <caption class="visually-hidden">Listado de eventos</caption>
            <thead><tr><th scope="col">Evento</th><th scope="col">Fecha</th><th scope="col">Ubicación</th><th scope="col">Reservas</th><th scope="col">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($eventos as $ev): [$texto, $clase] = estado_evento($ev['fecha']); ?>
                <tr>
                    <td data-label="Evento"><a class="fw-semibold" href="<?= e(url('/eventos/' . $ev['evento_id'])) ?>"><?= e($ev['nombre']) ?></a></td>
                    <td data-label="Fecha" class="text-nowrap"><span><?= e(fecha_es($ev['fecha'])) ?> <span class="badge text-bg-<?= e($clase) ?> ms-1"><?= e($texto) ?></span></span></td>
                    <td data-label="Ubicación"><?= e($ev['ubicacion']) ?></td>
                    <td data-label="Reservas"><?= (int) $ev['reservaciones'] ?></td>
                    <td data-label="Acciones"><div class="acciones">
                        <a class="btn btn-outline-primary btn-sm" href="<?= e(url('/eventos/' . $ev['evento_id'] . '/editar')) ?>" aria-label="Editar <?= e($ev['nombre']) ?>">Editar</a>
                        <a class="btn btn-outline-danger btn-sm" href="<?= e(url('/eventos/' . $ev['evento_id'] . '/eliminar')) ?>" aria-label="Eliminar <?= e($ev['nombre']) ?>">Eliminar</a>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
