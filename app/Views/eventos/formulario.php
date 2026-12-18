<div class="titulo-pagina"><h1><?= e($titulo) ?></h1></div>

<form class="panel" method="post" action="<?= e(url($accion)) ?>" novalidate style="max-width: 40rem">
    <?= \App\Core\Csrf::campo() ?>
    <?php if ($errores): ?><div class="alert alert-danger" role="alert">Revisa los campos marcados.</div><?php endif; ?>

    <div class="mb-3">
        <label class="form-label" for="nombre">Nombre</label>
        <input class="form-control<?= clase_campo($errores, 'nombre') ?>" id="nombre" name="nombre" maxlength="150" required value="<?= viejo($datos, 'nombre') ?>">
        <?= mensaje_campo($errores, 'nombre') ?>
    </div>
    <div class="mb-3">
        <label class="form-label" for="descripcion">Descripción <span class="ayuda fw-normal">(opcional)</span></label>
        <textarea class="form-control<?= clase_campo($errores, 'descripcion') ?>" id="descripcion" name="descripcion" rows="3" maxlength="500"><?= viejo($datos, 'descripcion') ?></textarea>
        <?= mensaje_campo($errores, 'descripcion') ?>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-5">
            <label class="form-label" for="fecha">Fecha</label>
            <input class="form-control<?= clase_campo($errores, 'fecha') ?>" type="date" id="fecha" name="fecha" required value="<?= viejo($datos, 'fecha') ?>">
            <?= mensaje_campo($errores, 'fecha') ?>
        </div>
        <div class="col-12 col-sm-7">
            <label class="form-label" for="ubicacion">Ubicación</label>
            <input class="form-control<?= clase_campo($errores, 'ubicacion') ?>" id="ubicacion" name="ubicacion" maxlength="150" required value="<?= viejo($datos, 'ubicacion') ?>">
            <?= mensaje_campo($errores, 'ubicacion') ?>
        </div>
    </div>
    <div class="acciones">
        <button class="btn btn-primary" type="submit">Guardar evento</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('/eventos')) ?>">Cancelar</a>
    </div>
</form>
