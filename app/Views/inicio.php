<div class="titulo-pagina">
    <div>
        <h1>Resumen</h1>
        <p>Eventos, clientes y reservaciones de un vistazo.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/reservaciones/nueva')) ?>">Nueva reservación</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-4"><a class="text-decoration-none" href="<?= e(url('/eventos')) ?>"><div class="contador">
        <div class="numero"><?= (int) $totalEventos ?></div><div class="rotulo">Eventos</div></div></a></div>
    <div class="col-4"><a class="text-decoration-none" href="<?= e(url('/clientes')) ?>"><div class="contador">
        <div class="numero"><?= (int) $totalClientes ?></div><div class="rotulo">Clientes</div></div></a></div>
    <div class="col-4"><a class="text-decoration-none" href="<?= e(url('/reservaciones')) ?>"><div class="contador">
        <div class="numero"><?= (int) $totalReservaciones ?></div><div class="rotulo">Reservaciones</div></div></a></div>
</div>

<section class="panel" aria-labelledby="titulo-proximos">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 id="titulo-proximos" class="mb-0">Próximos eventos</h2>
        <a class="btn btn-outline-primary btn-sm" href="<?= e(url('/eventos/nuevo')) ?>">Nuevo evento</a>
    </div>
    <?php if (!$proximos): ?>
        <p class="vacio mb-0">No hay eventos próximos. Crea el primero con «Nuevo evento».</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table tabla-apilada">
                <caption class="visually-hidden">Próximos eventos con su fecha, ubicación y reservaciones</caption>
                <thead><tr><th scope="col">Evento</th><th scope="col">Fecha</th><th scope="col">Ubicación</th><th scope="col">Reservaciones</th></tr></thead>
                <tbody>
                <?php foreach ($proximos as $ev): [$texto, $clase] = estado_evento($ev['fecha']); ?>
                    <tr>
                        <td data-label="Evento"><a class="fw-semibold" href="<?= e(url('/eventos/' . $ev['evento_id'])) ?>"><?= e($ev['nombre']) ?></a></td>
                        <td data-label="Fecha"><span><?= e(fecha_es($ev['fecha'])) ?> <span class="badge text-bg-<?= e($clase) ?> ms-1"><?= e($texto) ?></span></span></td>
                        <td data-label="Ubicación"><?= e($ev['ubicacion']) ?></td>
                        <td data-label="Reservaciones"><?= (int) $ev['reservaciones'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
