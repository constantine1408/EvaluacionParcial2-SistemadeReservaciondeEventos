<div class="titulo-pagina"><h1>Cancelar reservación</h1></div>
<section class="panel" style="max-width: 40rem">
    <p class="mb-2">Vas a cancelar la reservación de <strong><?= e($reservacion['cliente_nombre'] . ' ' . $reservacion['cliente_apellido']) ?></strong>
        en <strong><?= e($reservacion['evento']) ?></strong> (<?= e(fecha_es($reservacion['fecha'])) ?>).</p>
    <p class="ayuda">El cliente y el evento se conservan.</p>
    <form method="post" action="<?= e(url('/reservaciones/' . $reservacion['evento_id'] . '/' . $reservacion['cliente_id'] . '/eliminar')) ?>" class="acciones">
        <?= \App\Core\Csrf::campo() ?>
        <button class="btn btn-danger" type="submit">Cancelar reservación</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('/reservaciones')) ?>">Volver</a>
    </form>
</section>
