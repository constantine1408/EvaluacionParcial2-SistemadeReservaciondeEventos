<div class="estado-error">
    <div class="codigo"><?= e($codigo) ?></div>
    <h1 class="h3 mt-3"><?= e($titulo) ?></h1>
    <p class="text-secondary mx-auto" style="max-width: 32rem"><?= e($mensaje) ?></p>
    <a class="btn btn-primary" href="<?= e(url('/')) ?>">Volver al inicio</a>
</div>
