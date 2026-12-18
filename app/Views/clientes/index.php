<div class="titulo-pagina">
    <div><h1>Clientes</h1><p>Busca por nombre, apellido o correo.</p></div>
    <a class="btn btn-primary" href="<?= e(url('/clientes/nuevo')) ?>">Nuevo cliente</a>
</div>

<form class="row g-2 mb-3" method="get" action="<?= e(url('/clientes')) ?>" role="search">
    <div class="col"><label class="visually-hidden" for="q">Buscar clientes</label>
        <input class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="Nombre, apellido o correo"></div>
    <div class="col-auto"><button class="btn btn-outline-primary" type="submit">Buscar</button></div>
    <?php if ($q !== ''): ?><div class="col-auto"><a class="btn btn-link" href="<?= e(url('/clientes')) ?>">Limpiar</a></div><?php endif; ?>
</form>

<?php if (!$clientes): ?>
    <p class="vacio"><?= $q !== '' ? 'No hay clientes que coincidan con la búsqueda.' : 'Todavía no hay clientes registrados.' ?></p>
<?php else: ?>
    <p class="ayuda mb-2"><?= count($clientes) ?> <?= count($clientes) === 1 ? 'cliente' : 'clientes' ?></p>
    <div class="table-responsive">
        <table class="table tabla-apilada">
            <caption class="visually-hidden">Listado de clientes</caption>
            <thead><tr><th scope="col">Cliente</th><th scope="col">Correo</th><th scope="col">Teléfono</th><th scope="col">Reservas</th><th scope="col">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($clientes as $c): $nombre = $c['nombre'] . ' ' . $c['apellido']; ?>
                <tr>
                    <td data-label="Cliente"><a class="fw-semibold" href="<?= e(url('/clientes/' . $c['cliente_id'])) ?>"><?= e($nombre) ?></a></td>
                    <td data-label="Correo"><?= e($c['email']) ?></td>
                    <td data-label="Teléfono" class="text-nowrap"><?= e($c['telefono']) ?></td>
                    <td data-label="Reservas"><?= (int) $c['reservaciones'] ?></td>
                    <td data-label="Acciones"><div class="acciones">
                        <a class="btn btn-outline-primary btn-sm" href="<?= e(url('/clientes/' . $c['cliente_id'] . '/editar')) ?>" aria-label="Editar a <?= e($nombre) ?>">Editar</a>
                        <a class="btn btn-outline-danger btn-sm" href="<?= e(url('/clientes/' . $c['cliente_id'] . '/eliminar')) ?>" aria-label="Eliminar a <?= e($nombre) ?>">Eliminar</a>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
