<div class="titulo-pagina"><h1>Nueva reservación</h1></div>

<form class="panel" method="post" action="<?= e(url('/reservaciones')) ?>" novalidate style="max-width: 40rem">
    <?= \App\Core\Csrf::campo() ?>
    <?php if ($errores): ?>
        <div class="alert alert-danger" role="alert"><?= e($errores['_general'] ?? 'Revisa los campos marcados.') ?></div>
    <?php endif; ?>

    <div class="mb-3">
        <label class="form-label" for="evento_id">Evento</label>
        <select class="form-select<?= clase_campo($errores, 'evento_id') ?>" id="evento_id" name="evento_id" required>
            <option value="">Selecciona un evento</option>
            <?php foreach ($eventos as $ev): ?>
                <option value="<?= (int) $ev['evento_id'] ?>"<?= (string) $ev['evento_id'] === ($datos['evento_id'] ?? '') ? ' selected' : '' ?>><?= e($ev['nombre'] . ' · ' . fecha_es($ev['fecha'])) ?></option>
            <?php endforeach; ?>
        </select>
        <?= mensaje_campo($errores, 'evento_id') ?>
        <?php if (!$eventos): ?><div class="ayuda mt-1">No hay eventos futuros. <a href="<?= e(url('/eventos/nuevo')) ?>">Crea uno</a> primero.</div><?php endif; ?>
    </div>
    <div class="mb-4">
        <label class="form-label" for="cliente_id">Cliente</label>
        <select class="form-select<?= clase_campo($errores, 'cliente_id') ?>" id="cliente_id" name="cliente_id" required>
            <option value="">Selecciona un cliente</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= (int) $c['cliente_id'] ?>"<?= (string) $c['cliente_id'] === ($datos['cliente_id'] ?? '') ? ' selected' : '' ?>><?= e($c['apellido'] . ', ' . $c['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
        <?= mensaje_campo($errores, 'cliente_id') ?>
        <?php if (!$clientes): ?><div class="ayuda mt-1">No hay clientes. <a href="<?= e(url('/clientes/nuevo')) ?>">Registra uno</a> primero.</div><?php endif; ?>
    </div>
    <div class="acciones">
        <button class="btn btn-primary" type="submit">Registrar reservación</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('/reservaciones')) ?>">Cancelar</a>
    </div>
</form>
