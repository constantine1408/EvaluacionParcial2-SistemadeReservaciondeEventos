<?php $nombre = $cliente['nombre'] . ' ' . $cliente['apellido']; ?>
<div class="titulo-pagina">
    <div><h1><?= e($nombre) ?></h1></div>
    <div class="acciones">
        <a class="btn btn-primary" href="<?= e(url('/reservaciones/nueva?cliente_id=' . $cliente['cliente_id'])) ?>">Reservar un evento</a>
        <a class="btn btn-outline-primary" href="<?= e(url('/clientes/' . $cliente['cliente_id'] . '/editar')) ?>">Editar</a>
        <a class="btn btn-outline-danger" href="<?= e(url('/clientes/' . $cliente['cliente_id'] . '/eliminar')) ?>">Eliminar</a>
    </div>
</div>

<section class="panel">
    <dl class="ficha row mb-0">
        <div class="col-sm-6"><dt>Correo</dt><dd class="mb-0"><?= e($cliente['email']) ?></dd></div>
        <div class="col-sm-6"><dt>Teléfono</dt><dd class="mb-0"><?= e($cliente['telefono']) ?></dd></div>
    </dl>
</section>

<section class="panel" aria-labelledby="titulo-reservas">
    <h2 id="titulo-reservas">Eventos reservados (<?= count($reservaciones) ?>)</h2>
    <?php if (!$reservaciones): ?>
        <p class="vacio mb-0">Este cliente no tiene reservaciones.</p>
    <?php else: ?>
        <div class="table-responsive"><table class="table tabla-apilada">
            <caption class="visually-hidden">Eventos reservados por este cliente</caption>
            <thead><tr><th scope="col">Evento</th><th scope="col">Fecha</th><th scope="col">Ubicación</th><th scope="col">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($reservaciones as $r): [$texto, $clase] = estado_evento($r['fecha']); ?>
                <tr>
                    <td data-label="Evento"><a class="fw-semibold" href="<?= e(url('/eventos/' . $r['evento_id'])) ?>"><?= e($r['nombre']) ?></a></td>
                    <td data-label="Fecha" class="text-nowrap"><span><?= e(fecha_es($r['fecha'])) ?> <span class="badge text-bg-<?= e($clase) ?> ms-1"><?= e($texto) ?></span></span></td>
                    <td data-label="Ubicación"><?= e($r['ubicacion']) ?></td>
                    <td data-label="Acciones"><a class="btn btn-outline-danger btn-sm" href="<?= e(url('/reservaciones/' . $r['evento_id'] . '/' . $cliente['cliente_id'] . '/eliminar')) ?>" aria-label="Cancelar la reservación de <?= e($r['nombre']) ?>">Cancelar</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</section>
