<?php [$texto, $clase] = estado_evento($evento['fecha']); ?>
<div class="titulo-pagina">
    <div><h1><?= e($evento['nombre']) ?></h1><p><span class="badge text-bg-<?= e($clase) ?>"><?= e($texto) ?></span></p></div>
    <div class="acciones">
        <a class="btn btn-primary" href="<?= e(url('/reservaciones/nueva?evento_id=' . $evento['evento_id'])) ?>">Reservar</a>
        <a class="btn btn-outline-primary" href="<?= e(url('/eventos/' . $evento['evento_id'] . '/editar')) ?>">Editar</a>
        <a class="btn btn-outline-danger" href="<?= e(url('/eventos/' . $evento['evento_id'] . '/eliminar')) ?>">Eliminar</a>
    </div>
</div>

<section class="panel">
    <dl class="ficha row mb-0">
        <div class="col-sm-4"><dt>Fecha</dt><dd><?= e(fecha_es($evento['fecha'])) ?></dd></div>
        <div class="col-sm-8"><dt>Ubicación</dt><dd><?= e($evento['ubicacion']) ?></dd></div>
        <div class="col-12"><dt>Descripción</dt><dd class="mb-0"><?= $evento['descripcion'] !== null && $evento['descripcion'] !== '' ? nl2br(e($evento['descripcion'])) : '<span class="ayuda">Sin descripción.</span>' ?></dd></div>
    </dl>
</section>

<section class="panel" aria-labelledby="titulo-asistentes">
    <h2 id="titulo-asistentes">Clientes con reservación (<?= count($asistentes) ?>)</h2>
    <?php if (!$asistentes): ?>
        <p class="vacio mb-0">Todavía nadie reservó este evento.</p>
    <?php else: ?>
        <div class="table-responsive"><table class="table tabla-apilada">
            <caption class="visually-hidden">Clientes con reservación en este evento</caption>
            <thead><tr><th scope="col">Cliente</th><th scope="col">Correo</th><th scope="col">Reservó el</th><th scope="col">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($asistentes as $a): ?>
                <tr>
                    <td data-label="Cliente"><a class="fw-semibold" href="<?= e(url('/clientes/' . $a['cliente_id'])) ?>"><?= e($a['nombre'] . ' ' . $a['apellido']) ?></a></td>
                    <td data-label="Correo"><?= e($a['email']) ?></td>
                    <td data-label="Reservó el"><?= e(fecha_es($a['fecha_reserva'])) ?></td>
                    <td data-label="Acciones"><a class="btn btn-outline-danger btn-sm" href="<?= e(url('/reservaciones/' . $evento['evento_id'] . '/' . $a['cliente_id'] . '/eliminar')) ?>" aria-label="Cancelar la reservación de <?= e($a['nombre'] . ' ' . $a['apellido']) ?>">Cancelar</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</section>
