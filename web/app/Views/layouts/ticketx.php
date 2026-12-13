<!doctype html>
<html lang="es" class="erp-loading">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#18084a">
    <title><?= esc($this->renderSection('title')) ?> | TicketX ERP</title>
    <link rel="preload" href="<?= esc(asset_url('assets/fonts/InterVariable.woff2'), 'attr') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0">
    <link rel="stylesheet" href="<?= esc(asset_url('assets/css/ticketx.css'), 'attr') ?>">
    <script src="<?= esc(base_url('assets/erp.js'), 'attr') ?>" defer></script>
</head>
<?php
    $uriSegments = service('uri')->getSegments();
    $section = $uriSegments[1] ?? 'dashboard';
    $initial = mb_strtoupper(mb_substr((string) session()->get('user_name'), 0, 1));
?>
<body class="erp-body">
    <div class="erp-loader" role="status" aria-live="polite" aria-label="Cargando el panel">
        <div class="erp-loader-content">
            <span class="erp-loader-mark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m3 9 15-6 3 7a3 3 0 0 0-2 5l1 3-15 6-1-3a3 3 0 0 0-2-5L1 13l2-4Z"/></svg></span>
            <p>Cargando panel</p>
        </div>
    </div>
    <noscript><style>.erp-loader{display:none}.erp-loading{overflow:auto}.erp-loading .erp-shell{opacity:1}</style></noscript>
    <div class="erp-shell">
        <aside class="erp-sidebar" id="erp-sidebar">
            <a class="erp-logo" href="<?= esc(url_to('erp-dashboard'), 'attr') ?>" aria-label="TicketX ERP">
                <img src="<?= esc(asset_url('assets/images/logo.png'), 'attr') ?>" alt="TicketX ERP" class="erp-logo-img">
                <span>TicketX <strong>ERP</strong></span>
            </a>
            <nav class="erp-nav" aria-label="Navegación ERP">
                <a class="<?= $section === 'dashboard' ? 'is-active' : '' ?>" href="<?= esc(url_to('erp-dashboard'), 'attr') ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5v8a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8Z"/></svg><span>Dashboard</span></a>
                <a class="<?= $section === 'eventos' ? 'is-active' : '' ?>" href="<?= esc(url_to('erp-events'), 'attr') ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4v3m14-3v3M4 9h16M5 6h14a1 1 0 0 1 1 1v13H4V7a1 1 0 0 1 1-1Z"/><path d="M8 13h3m2 0h3m-8 4h3"/></svg><span>Eventos</span></a>
                <a class="<?= $section === 'tickets' ? 'is-active' : '' ?>" href="<?= esc(url_to('erp-tickets'), 'attr') ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 15-6 3 7a3 3 0 0 0-2 5l1 3-15 6-1-3a3 3 0 0 0-2-5L1 13l2-4Z"/><path d="m9 9 2 5m2-7 2 5"/></svg><span>Tickets</span></a>
                <a class="<?= $section === 'empleados' ? 'is-active' : '' ?>" href="<?= esc(url_to('erp-employees'), 'attr') ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a5 5 0 0 1 10 0v2m2-14a3 3 0 0 1 0 5.8M16 14a5 5 0 0 1 5 5v1"/></svg><span>Empleados</span></a>
            </nav>
            <p class="sidebar-caption">Gestión inteligente de eventos</p>
        </aside>

        <div class="erp-workspace">
            <header class="erp-topbar">
                <button class="mobile-menu" type="button" data-sidebar-toggle aria-controls="erp-sidebar" aria-expanded="false" aria-label="Abrir menú"><span></span><span></span><span></span></button>
                <div class="topbar-actions">
                    <button class="icon-button" type="button" aria-label="Notificaciones"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg></button>
                    <details class="profile-menu">
                        <summary><span class="avatar"><?= esc($initial ?: 'A') ?></span><span class="profile-name"><?= esc((string) session()->get('user_name')) ?></span><span class="chevron">⌄</span></summary>
                        <div class="profile-popover">
                            <strong><?= esc((string) session()->get('user_name')) ?></strong>
                            <small><?= esc((string) session()->get('user_email')) ?></small>
                            <form action="<?= esc(url_to('erp-logout'), 'attr') ?>" method="post"><?= csrf_field() ?><button type="submit">Cerrar sesión</button></form>
                        </div>
                    </details>
                </div>
            </header>
            <main class="erp-main"><?= $this->renderSection('content') ?></main>
        </div>
    </div>
    <div class="sidebar-backdrop" data-sidebar-toggle></div>
    <?= $this->renderSection('modals') ?>
</body>
</html>
