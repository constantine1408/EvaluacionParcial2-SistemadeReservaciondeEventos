<div class="titulo-pagina"><h1>Eliminar cliente</h1></div>
<section class="panel" style="max-width: 40rem">
    <p class="mb-2">Vas a eliminar a <strong><?= e($cliente['nombre'] . ' ' . $cliente['apellido']) ?></strong> (<?= e($cliente['email']) ?>).</p>
    <?php if ($reservaciones > 0): ?>
        <div class="alert alert-warning" role="status">Tiene <?= (int) $reservaciones ?> <?= $reservaciones === 1 ? 'reservación' : 'reservaciones' ?>, que se eliminarán también. Los eventos no se borran.</div>
    <?php endif; ?>
    <p class="ayuda">Esta acción no se puede deshacer.</p>
    <form method="post" action="<?= e(url('/clientes/' . $cliente['cliente_id'] . '/eliminar')) ?>" class="acciones">
        <?= \App\Core\Csrf::campo() ?>
        <button class="btn btn-danger" type="submit">Eliminar cliente</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('/clientes/' . $cliente['cliente_id'])) ?>">Cancelar</a>
    </form>
</section>
