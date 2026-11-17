<?php
    $sessionRole = strtolower((string) session()->get('user_role'));
    $canAccessErp = (bool) session()->get('erp_can_access')
        || in_array($sessionRole, ['coordinador', 'empleado', 'acceso'], true);
?>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= esc(url_to('home'), 'attr') ?>" aria-label="Eventik, inicio">
            <span class="material-symbols-rounded brand-icon" aria-hidden="true">confirmation_number</span><span>Eventik</span>
        </a>
        <button class="menu-toggle icon-button" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="Abrir menú">
            <span class="material-symbols-rounded" aria-hidden="true">menu</span>
        </button>
        <nav class="main-nav" id="main-nav" aria-label="Navegación principal">
            <a class="nav-link <?= url_is('/') ? 'active' : '' ?>" href="<?= esc(url_to('home'), 'attr') ?>" <?= url_is('/') ? 'aria-current="page"' : '' ?>>Inicio</a>
            <a class="nav-link <?= url_is('eventos*') ? 'active' : '' ?>" href="<?= esc(url_to('events.index'), 'attr') ?>" <?= url_is('eventos*') ? 'aria-current="page"' : '' ?>>Eventos</a>
            <a class="nav-link <?= url_is('contacto') ? 'active' : '' ?>" href="<?= esc(url_to('contact'), 'attr') ?>" <?= url_is('contacto') ? 'aria-current="page"' : '' ?>>Contacto</a>
            <div class="mobile-auth">
                <?php if (session()->get('user_logged_in')): ?>
                    <?php if ($canAccessErp): ?><a class="button button-private" href="<?= esc(url_to('erp-dashboard'), 'attr') ?>"><span class="material-symbols-rounded" aria-hidden="true">admin_panel_settings</span> Área privada</a><?php endif ?>
                    <a class="button button-outline" href="<?= esc(url_to('profile'), 'attr') ?>">Mi perfil</a>
                    <form action="<?= esc(url_to('auth.logout'), 'attr') ?>" method="post"><?= csrf_field() ?><button class="button button-primary" type="submit">Cerrar sesión</button></form>
                <?php else: ?>
                    <a class="button button-outline" href="<?= esc(url_to('auth.login'), 'attr') ?>">Iniciar sesión</a>
                    <a class="button button-primary" href="<?= esc(url_to('auth.register'), 'attr') ?>">Registrarse</a>
                <?php endif ?>
            </div>
        </nav>
        <div class="header-auth">
            <?php if (session()->get('user_logged_in')): ?>
                <?php if ($canAccessErp): ?><a class="button button-private" href="<?= esc(url_to('erp-dashboard'), 'attr') ?>"><span class="material-symbols-rounded" aria-hidden="true">admin_panel_settings</span> Área privada</a><?php endif ?>
                <a class="button button-outline" href="<?= esc(url_to('profile'), 'attr') ?>">Mi perfil</a>
                <form action="<?= esc(url_to('auth.logout'), 'attr') ?>" method="post"><?= csrf_field() ?><button class="button button-primary" type="submit">Cerrar sesión</button></form>
            <?php else: ?>
                <a class="button button-outline" href="<?= esc(url_to('auth.login'), 'attr') ?>">Iniciar sesión</a>
                <a class="button button-primary" href="<?= esc(url_to('auth.register'), 'attr') ?>">Registrarse</a>
            <?php endif ?>
        </div>
    </div>
</header>
