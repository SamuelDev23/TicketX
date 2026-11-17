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
            <?php if (url_is('/')): ?>
                <div class="nav-categories">
                    <button class="nav-link categories-toggle" type="button" aria-expanded="false" aria-controls="category-menu">Categorías <span class="material-symbols-rounded" aria-hidden="true">expand_more</span></button>
                    <div class="category-menu" id="category-menu" hidden>
                        <?php foreach ($categories as $key => $category): ?>
                            <button type="button" data-category="<?= esc($key, 'attr') ?>"><span class="material-symbols-rounded" aria-hidden="true"><?= esc($category['icon']) ?></span><?= esc($category['label']) ?></button>
                        <?php endforeach ?>
                    </div>
                </div>
            <?php else: ?>
                <a class="nav-link" href="<?= esc(url_to('home'), 'attr') ?>#categorias">Categorías</a>
            <?php endif ?>
            <?php if (url_is('/')): ?>
                <button class="nav-link" type="button" data-info="tickets">Mis entradas</button>
                <button class="nav-link" type="button" data-info="contact">Contacto</button>
            <?php else: ?>
                <a class="nav-link" href="<?= esc(url_to('home'), 'attr') ?>">Mis entradas</a>
                <a class="nav-link" href="<?= esc(url_to('home'), 'attr') ?>">Contacto</a>
            <?php endif ?>
            <div class="mobile-auth">
                <a class="button button-outline" href="<?= esc(url_to('auth.login'), 'attr') ?>">Iniciar sesión</a>
                <a class="button button-primary" href="<?= esc(url_to('auth.register'), 'attr') ?>">Registrarse</a>
            </div>
        </nav>
        <div class="header-auth">
            <a class="button button-outline" href="<?= esc(url_to('auth.login'), 'attr') ?>">Iniciar sesión</a>
            <a class="button button-primary" href="<?= esc(url_to('auth.register'), 'attr') ?>">Registrarse</a>
        </div>
    </div>
</header>
