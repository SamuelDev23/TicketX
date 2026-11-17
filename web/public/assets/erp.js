(() => {
    const root = document.documentElement;
    const minimumLoaderTime = new Promise((resolve) => window.setTimeout(resolve, 320));
    const fontReady = document.fonts
        ? document.fonts.load('400 1rem Inter').then(() => document.fonts.ready)
        : Promise.resolve();
    const loaderTimeout = new Promise((resolve) => window.setTimeout(resolve, 3000));

    Promise.race([
        Promise.all([fontReady, minimumLoaderTime]),
        loaderTimeout,
    ]).then(() => {
        window.requestAnimationFrame(() => {
            root.classList.remove('erp-loading');
            root.classList.add('erp-ready');
            window.setTimeout(() => document.querySelector('.erp-loader')?.remove(), 320);
        });
    });

    const body = document.body;
    const sidebarButtons = document.querySelectorAll('[data-sidebar-toggle]');
    sidebarButtons.forEach((button) => button.addEventListener('click', () => {
        const open = body.classList.toggle('sidebar-open');
        document.querySelector('.mobile-menu')?.setAttribute('aria-expanded', String(open));
    }));

    document.querySelectorAll('.erp-nav a').forEach((link) => link.addEventListener('click', () => {
        body.classList.remove('sidebar-open');
    }));

    const dialogs = document.querySelectorAll('dialog');
    document.querySelectorAll('[data-modal-close]').forEach((button) => button.addEventListener('click', () => button.closest('dialog')?.close()));
    dialogs.forEach((dialog) => dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    }));

    const dataElement = document.querySelector('#events-data');
    if (!dataElement) return;

    const events = JSON.parse(dataElement.textContent || '[]');
    const eventById = new Map(events.map((event) => [String(event.id), event]));
    const detailModal = document.querySelector('#event-detail-modal');
    const formModal = document.querySelector('#event-form-modal');
    const eventForm = document.querySelector('[data-event-form]');
    const createAction = eventForm?.action || '';
    let selectedEventId = null;

    const formatDate = (value) => new Intl.DateTimeFormat('es-ES', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(value.replace(' ', 'T')));
    const toInputDate = (value) => value ? value.replace(' ', 'T').slice(0, 16) : '';
    const number = (value) => new Intl.NumberFormat('es-ES').format(Number(value || 0));

    const openDetail = (event) => {
        selectedEventId = String(event.id);
        detailModal.querySelector('[data-detail-name]').textContent = event.nombre;
        detailModal.querySelector('[data-detail-description]').textContent = event.descripcion;
        detailModal.querySelector('[data-detail-date]').textContent = `${formatDate(event.fecha_inicio)} — ${formatDate(event.fecha_fin)}`;
        detailModal.querySelector('[data-detail-location]').textContent = event.lugar;
        detailModal.querySelector('[data-detail-tickets]').textContent = `${number(event.vendidos)} / ${number(event.capacidad)}`;
        detailModal.querySelector('[data-detail-users]').textContent = number(event.asistentes);
        detailModal.querySelector('[data-detail-employees]').textContent = number(event.empleados);
        const status = detailModal.querySelector('[data-detail-status]');
        status.textContent = event.estado === 'publicado' ? 'Publicado' : 'Borrador';
        status.className = `status-pill status-${event.estado}`;
        detailModal.querySelector('[data-detail-cover]').className = `event-cover theme-${(Number(event.id) % 5) + 1}`;
        detailModal.showModal();
    };

    const fillForm = (event = null) => {
        eventForm.reset();
        selectedEventId = event ? String(event.id) : null;
        eventForm.action = event ? `${createAction}/${event.id}` : createAction;
        formModal.querySelector('[data-form-title]').textContent = event ? 'Editar evento' : 'Nuevo evento';
        eventForm.querySelector('[name="nombre"]').value = event?.nombre || '';
        eventForm.querySelector('[name="descripcion"]').value = event?.descripcion || '';
        eventForm.querySelector('[name="lugar"]').value = event?.lugar || '';
        eventForm.querySelector('[name="fecha_inicio"]').value = toInputDate(event?.fecha_inicio);
        eventForm.querySelector('[name="fecha_fin"]').value = toInputDate(event?.fecha_fin);
        eventForm.querySelector('[name="capacidad"]').value = event?.capacidad || '';
        eventForm.querySelector('[name="estado"]').value = event?.estado || 'publicado';
        formModal.showModal();
    };

    document.querySelectorAll('[data-event-view]').forEach((button) => button.addEventListener('click', () => openDetail(eventById.get(button.dataset.eventView))));
    document.querySelectorAll('[data-event-edit]').forEach((button) => button.addEventListener('click', () => fillForm(eventById.get(button.dataset.eventEdit))));
    document.querySelector('[data-event-create]')?.addEventListener('click', () => fillForm());
    document.querySelector('[data-detail-edit]')?.addEventListener('click', () => {
        detailModal.close();
        fillForm(eventById.get(selectedEventId));
    });

    document.querySelectorAll('[data-delete-form]').forEach((form) => form.addEventListener('submit', (event) => {
        if (!window.confirm('¿Seguro que quieres eliminar este evento? Esta acción no se puede deshacer.')) event.preventDefault();
    }));

    const search = document.querySelector('[data-event-search]');
    const filter = document.querySelector('[data-event-filter]');
    const rows = [...document.querySelectorAll('[data-event-row]')];
    const applyFilters = () => {
        const term = (search?.value || '').trim().toLocaleLowerCase('es');
        const status = filter?.value || '';
        let visible = 0;
        rows.forEach((row) => {
            const show = (!term || row.dataset.name.includes(term)) && (!status || row.dataset.status === status);
            row.hidden = !show;
            if (show) visible += 1;
        });
        document.querySelector('[data-visible-count]').textContent = String(visible);
        document.querySelector('[data-search-empty]').hidden = visible !== 0;
    };
    search?.addEventListener('input', applyFilters);
    filter?.addEventListener('change', applyFilters);

    const reopen = document.querySelector('[data-reopen-event-form]');
    if (reopen) {
        fillForm(JSON.parse(reopen.dataset.oldEvent || '{}'));
    }

    window.setTimeout(() => document.querySelector('[data-auto-dismiss]')?.remove(), 4500);
})();
