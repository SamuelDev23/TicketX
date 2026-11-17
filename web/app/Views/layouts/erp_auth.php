<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f5ff">
    <title><?= esc($this->renderSection('title')) ?> | TicketX ERP</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/erp-login.css'), 'attr') ?>">
    <script src="<?= esc(base_url('assets/erp-login.js'), 'attr') ?>" defer></script>
</head>
<body class="erp-auth-page">
    <main class="erp-auth-shell">
        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
