<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#5b18df">
    <title><?= esc($this->renderSection('title')) ?> | Eventik</title>
    <link rel="icon" type="image/svg+xml" href="<?= esc(asset_url('assets/eventik.svg'), 'attr') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0">
    <link rel="stylesheet" href="<?= esc(asset_url('assets/css/home.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(asset_url('assets/css/auth.css'), 'attr') ?>">
    <script src="<?= esc(asset_url('assets/js/home.js'), 'attr') ?>" defer></script>
    <script src="<?= esc(asset_url('assets/js/auth.js'), 'attr') ?>" defer></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body class="auth-page <?= esc($this->renderSection('bodyClass'), 'attr') ?>">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <?= $this->include('components/site_header') ?>
    <main id="contenido"><?= $this->renderSection('content') ?></main>
</body>
</html>
