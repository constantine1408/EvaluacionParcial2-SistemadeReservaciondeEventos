<div class="titulo-pagina"><h1><?= e($titulo) ?></h1></div>

<form class="panel" method="post" action="<?= e(url($accion)) ?>" novalidate style="max-width: 40rem">
    <?= \App\Core\Csrf::campo() ?>
    <?php if ($errores): ?><div class="alert alert-danger" role="alert">Revisa los campos marcados.</div><?php endif; ?>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6">
            <label class="form-label" for="nombre">Nombre</label>
            <input class="form-control<?= clase_campo($errores, 'nombre') ?>" id="nombre" name="nombre" maxlength="100" required autocomplete="given-name" value="<?= viejo($datos, 'nombre') ?>">
            <?= mensaje_campo($errores, 'nombre') ?>
        </div>
        <div class="col-12 col-sm-6">
            <label class="form-label" for="apellido">Apellido</label>
            <input class="form-control<?= clase_campo($errores, 'apellido') ?>" id="apellido" name="apellido" maxlength="100" required autocomplete="family-name" value="<?= viejo($datos, 'apellido') ?>">
            <?= mensaje_campo($errores, 'apellido') ?>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="email">Correo electrónico</label>
        <input class="form-control<?= clase_campo($errores, 'email') ?>" type="email" id="email" name="email" maxlength="150" required autocomplete="email" value="<?= viejo($datos, 'email') ?>">
        <?= mensaje_campo($errores, 'email') ?>
    </div>
    <div class="mb-4">
        <label class="form-label" for="telefono">Teléfono</label>
        <input class="form-control<?= clase_campo($errores, 'telefono') ?>" type="tel" id="telefono" name="telefono" maxlength="20" required autocomplete="tel" aria-describedby="ayuda-telefono" value="<?= viejo($datos, 'telefono') ?>">
        <div class="ayuda mt-1" id="ayuda-telefono">Entre 7 y 15 dígitos. Se aceptan espacios y guiones.</div>
        <?= mensaje_campo($errores, 'telefono') ?>
    </div>
    <div class="acciones">
        <button class="btn btn-primary" type="submit">Guardar cliente</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('/clientes')) ?>">Cancelar</a>
    </div>
</form>
