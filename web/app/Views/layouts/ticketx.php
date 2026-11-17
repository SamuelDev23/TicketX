<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($this->renderSection('title')) ?> | TicketX</title>
    <link rel="stylesheet" href="<?= esc(asset_url('assets/css/ticketx.css'), 'attr') ?>">
</head>
<body>
    <header>
        <nav aria-label="Navegación principal">
            <a class="brand" href="<?= esc(url_to('home'), 'attr') ?>">TicketX</a>
            <a href="<?= esc(url_to('erp'), 'attr') ?>">ERP</a>
        </nav>
    </header>
    <main>
        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
