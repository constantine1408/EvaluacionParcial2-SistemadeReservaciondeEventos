<div class="titulo-pagina"><h1>Eliminar evento</h1></div>
<section class="panel" style="max-width: 40rem">
    <p class="mb-2">Vas a eliminar el evento <strong><?= e($evento['nombre']) ?></strong> del <?= e(fecha_es($evento['fecha'])) ?>.</p>
    <?php if ($reservaciones > 0): ?>
        <div class="alert alert-warning" role="status">Tiene <?= (int) $reservaciones ?> <?= $reservaciones === 1 ? 'reservación' : 'reservaciones' ?>, que se eliminarán también. Los clientes no se borran.</div>
    <?php endif; ?>
    <p class="ayuda">Esta acción no se puede deshacer.</p>
    <form method="post" action="<?= e(url('/eventos/' . $evento['evento_id'] . '/eliminar')) ?>" class="acciones">
        <?= \App\Core\Csrf::campo() ?>
        <button class="btn btn-danger" type="submit">Eliminar evento</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('/eventos/' . $evento['evento_id'])) ?>">Cancelar</a>
    </form>
</section>
