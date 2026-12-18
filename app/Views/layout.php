<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · Reservación de eventos</title>
    <link href="<?= e(url('/assets/css/bootstrap.min.css')) ?>" rel="stylesheet">
    <link href="<?= e(url('/assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<a class="saltar" href="#contenido">Ir al contenido</a>

<header class="barra">
    <nav class="navbar navbar-expand-md container py-2" aria-label="Principal">
        <a class="navbar-brand d-flex align-items-center gap-3" href="<?= e(url('/')) ?>">
            <img src="<?= e(url('/assets/img/logo-uniandes.png')) ?>" width="1291" height="464" alt="UNIANDES" class="logo">
            <span class="marca">Reservación de eventos</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Abrir el menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="menu">
            <ul class="navbar-nav gap-md-1">
                <?php foreach (['inicio' => ['/', 'Inicio'], 'eventos' => ['/eventos', 'Eventos'], 'clientes' => ['/clientes', 'Clientes'], 'reservaciones' => ['/reservaciones', 'Reservaciones']] as $clave => [$ruta, $texto]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $seccion === $clave ? ' activo' : '' ?>" href="<?= e(url($ruta)) ?>"<?= $seccion === $clave ? ' aria-current="page"' : '' ?>><?= e($texto) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
</header>

<main id="contenido" class="container py-4 py-md-5 flex-grow-1" tabindex="-1">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['tipo']) ?>" role="<?= $flash['tipo'] === 'danger' ? 'alert' : 'status' ?>"><?= e($flash['texto']) ?></div>
    <?php endif; ?>
    <?= $contenido ?>
</main>

<footer class="pie">
    <div class="container py-3 small">Proyecto académico · Universidad Regional Autónoma de los Andes</div>
</footer>

<script src="<?= e(url('/assets/js/bootstrap.bundle.min.js')) ?>"></script>
</body>
</html>
