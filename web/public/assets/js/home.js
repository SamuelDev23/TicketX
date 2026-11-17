(() => {
    'use strict';

    const menu = document.getElementById('main-nav');
    const menuToggle = document.querySelector('.menu-toggle');
    const categoriesToggle = document.querySelector('.categories-toggle');
    const categoryMenu = document.getElementById('category-menu');
    const closeMobileMenu = () => {
        if (!menu || !menuToggle) return;
        menu.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Abrir menú');
    };

    if (menu && menuToggle) {
        menuToggle.addEventListener('click', () => {
            const open = menu.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(open));
            menuToggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
        });
    }

    if (categoriesToggle && categoryMenu) {
        categoriesToggle.addEventListener('click', () => {
            const open = categoryMenu.hidden;
            categoryMenu.hidden = !open;
            categoriesToggle.setAttribute('aria-expanded', String(open));
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            if (categoryMenu) categoryMenu.hidden = true;
            if (categoriesToggle) categoriesToggle.setAttribute('aria-expanded', 'false');
            closeMobileMenu();
        }
    });
    document.addEventListener('click', (event) => {
        if (categoryMenu && categoriesToggle && !event.target.closest('.nav-categories')) {
            categoryMenu.hidden = true;
            categoriesToggle.setAttribute('aria-expanded', 'false');
        }
    });

    const dataElement = document.getElementById('events-data');
    if (!dataElement) return;

    const { events, imageBase } = JSON.parse(dataElement.textContent);
    const eventById = new Map(events.map((event) => [event.id, event]));
    const cards = [...document.querySelectorAll('[data-event-card]')];
    const searchForm = document.getElementById('event-search');
    const searchInput = document.getElementById('search-input');
    const filterStatus = document.getElementById('filter-status');
    const resultsMessage = document.getElementById('results-message');
    const emptyState = document.getElementById('empty-state');
    const featuredSection = document.getElementById('featured-section');
    const upcomingSection = document.getElementById('proximos');
    const showAllUpcoming = document.getElementById('show-all-upcoming');
    const eventDialog = document.getElementById('event-dialog');
    const infoDialog = document.getElementById('info-dialog');
    let activeCategory = '';
    let searchTerm = '';
    let showAll = false;

    const normalize = (value) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    function applyFilters({ scroll = false } = {}) {
        let visibleCount = 0;
        let featuredCount = 0;
        let upcomingCount = 0;
        const normalizedTerm = normalize(searchTerm.trim());

        cards.forEach((card) => {
            const event = eventById.get(card.dataset.eventCard);
            const haystack = normalize(`${event.title} ${event.city} ${event.venue} ${event.label} ${event.category}`);
            const matches = (!activeCategory || event.category === activeCategory) && (!normalizedTerm || haystack.includes(normalizedTerm));
            const isExtraHidden = card.hasAttribute('data-extra') && !showAll && !activeCategory && !normalizedTerm;
            card.hidden = !matches || isExtraHidden;
            if (matches && !isExtraHidden) {
                visibleCount += 1;
                event.featured ? featuredCount++ : upcomingCount++;
            }
        });

        featuredSection.hidden = featuredCount === 0;
        upcomingSection.hidden = upcomingCount === 0;
        emptyState.hidden = visibleCount !== 0;
        const hasFilter = Boolean(activeCategory || normalizedTerm);
        filterStatus.hidden = !hasFilter;
        if (hasFilter) {
            const categoryLabel = activeCategory ? document.querySelector(`[data-category="${activeCategory}"] span`)?.textContent || activeCategory : '';
            const filterDescription = [categoryLabel, searchTerm.trim() ? `“${searchTerm.trim()}”` : ''].filter(Boolean).join(' · ');
            resultsMessage.textContent = `${visibleCount} ${visibleCount === 1 ? 'evento encontrado' : 'eventos encontrados'} para ${filterDescription}`;
        }
        document.querySelectorAll('.category-button').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.category === activeCategory)));
        showAllUpcoming.textContent = showAll ? 'Mostrando todos' : 'Ver todos';
        if (!showAll) showAllUpcoming.insertAdjacentHTML('beforeend', '<span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>');
        if (scroll) document.getElementById('eventos').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function selectCategory(category) {
        activeCategory = activeCategory === category ? '' : category;
        showAll = true;
        applyFilters({ scroll: true });
        categoryMenu.hidden = true;
        categoriesToggle.setAttribute('aria-expanded', 'false');
        closeMobileMenu();
    }

    if (searchForm) {
        document.querySelectorAll('[data-category]').forEach((button) => button.addEventListener('click', () => selectCategory(button.dataset.category)));
        searchForm.addEventListener('submit', (event) => {
            event.preventDefault();
            searchTerm = searchInput.value;
            showAll = true;
            applyFilters({ scroll: true });
        });
        document.getElementById('clear-filter').addEventListener('click', () => {
            activeCategory = '';
            searchTerm = '';
            searchInput.value = '';
            applyFilters();
        });
        document.querySelector('[data-reset]').addEventListener('click', () => {
            activeCategory = '';
            searchTerm = '';
            searchInput.value = '';
            showAll = true;
            applyFilters();
        });
        showAllUpcoming.addEventListener('click', () => {
            showAll = true;
            applyFilters();
        });

        const query = new URLSearchParams(location.search).get('q');
        if (query) {
            searchInput.value = query;
            searchTerm = query;
            showAll = true;
        }

        applyFilters();
    }

    document.querySelectorAll('[data-explore]').forEach((link) => link.addEventListener('click', closeMobileMenu));

    document.querySelectorAll('[data-event]').forEach((button) => button.addEventListener('click', () => {
        const event = eventById.get(button.dataset.event);
        document.getElementById('event-dialog-image').src = imageBase + event.image;
        document.getElementById('event-dialog-image').alt = `Imagen de ${event.title}`;
        document.getElementById('event-dialog-category').textContent = event.label;
        document.getElementById('event-dialog-title').textContent = event.title;
        document.getElementById('event-dialog-date').textContent = event.date;
        document.getElementById('event-dialog-city').textContent = `${event.venue}, ${event.city}`;
        document.getElementById('event-dialog-description').textContent = event.description;
        document.getElementById('event-dialog-price').textContent = `${event.price} €`;
        eventDialog.showModal();
    }));

    const infoContent = {
        login: ['Tu espacio Eventik llegará pronto', 'Estamos preparando el acceso a tu cuenta para que puedas guardar tus eventos y llevar siempre tus entradas contigo.'],
        register: ['Muy pronto podrás unirte', 'El registro se activará cuando conectemos la cuenta de usuario y el proceso seguro de compra. Mientras tanto, descubre todos los planes de muestra.'],
        tickets: ['Tus entradas, siempre contigo', 'Esta sección reunirá tus próximas experiencias y el historial de compras cuando esté conectada la cuenta de usuario.'],
        contact: ['Queremos escucharte', 'El formulario y los canales de atención se incorporarán en el apartado de contacto de la siguiente fase.'],
        social: ['La conversación continúa pronto', 'Los perfiles sociales se enlazarán cuando estén disponibles los canales oficiales de Eventik.'],
    };
    document.querySelectorAll('[data-info]').forEach((button) => button.addEventListener('click', () => {
        const [title, description] = infoContent[button.dataset.info];
        document.getElementById('info-dialog-title').textContent = title;
        document.getElementById('info-dialog-description').textContent = description;
        infoDialog.showModal();
        closeMobileMenu();
    }));
    document.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => button.closest('dialog').close()));
    [eventDialog, infoDialog].forEach((dialog) => dialog.addEventListener('click', (event) => {
        const rect = dialog.getBoundingClientRect();
        if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
    }));

})();

