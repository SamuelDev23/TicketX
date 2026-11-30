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

    window.setTimeout(() => document.querySelector('[data-auto-dismiss]')?.remove(), 4500);

    const employeesDataElement = document.querySelector('#employees-data');
    if (employeesDataElement) {
        const employees = JSON.parse(employeesDataElement.textContent || '[]');
        const employeeById = new Map(employees.map((employee) => [String(employee.id), employee]));
        const employeeModal = document.querySelector('#employee-form-modal');
        const employeeForm = document.querySelector('[data-employee-form]');
        const employeeCreateAction = employeeForm?.action || '';

        const fillEmployeeForm = (employee = null) => {
            employeeForm.reset();
            employeeForm.action = employee ? `${employeeCreateAction}/${employee.id}` : employeeCreateAction;
            employeeModal.querySelector('[data-employee-form-title]').textContent = employee ? 'Editar empleado' : 'Nuevo empleado';
            employeeForm.querySelector('[name="nombre"]').value = employee?.nombre || '';
            employeeForm.querySelector('[name="apellidos"]').value = employee?.apellidos || '';
            employeeForm.querySelector('[name="correo"]').value = employee?.correo || '';
            employeeForm.querySelector('[name="telefono"]').value = employee?.telefono || '';
            employeeForm.querySelector('[name="dni"]').value = employee?.dni || '';
            employeeForm.querySelector('[name="rol"]').value = employee?.rol || 'empleado';

            const password = employeeForm.querySelector('[name="password"]');
            const confirmation = employeeForm.querySelector('[name="password_confirmation"]');
            password.required = !employee;
            confirmation.required = !employee;
            employeeModal.querySelectorAll('[data-password-required]').forEach((mark) => { mark.hidden = Boolean(employee); });
            employeeModal.querySelector('[data-password-help]').textContent = employee
                ? 'Déjala vacía para conservar la contraseña actual.'
                : 'Mínimo 8 caracteres.';
            employeeModal.showModal();
        };

        document.querySelector('[data-employee-create]')?.addEventListener('click', () => fillEmployeeForm());
        document.querySelectorAll('[data-employee-edit]').forEach((button) => button.addEventListener('click', () => {
            fillEmployeeForm(employeeById.get(button.dataset.employeeEdit));
        }));
        document.querySelectorAll('[data-employee-delete-form]').forEach((form) => form.addEventListener('submit', (event) => {
            if (!window.confirm('¿Seguro que quieres eliminar este empleado? Esta acción no se puede deshacer.')) event.preventDefault();
        }));

        const employeeSearch = document.querySelector('[data-employee-search]');
        const employeeFilter = document.querySelector('[data-employee-filter]');
        const employeeRows = [...document.querySelectorAll('[data-employee-row]')];
        const applyEmployeeFilters = () => {
            const term = (employeeSearch?.value || '').trim().toLocaleLowerCase('es');
            const role = employeeFilter?.value || '';
            let visible = 0;
            employeeRows.forEach((row) => {
                const show = (!term || row.dataset.search.includes(term)) && (!role || row.dataset.role === role);
                row.hidden = !show;
                if (show) visible += 1;
            });
            document.querySelector('[data-employee-visible-count]').textContent = String(visible);
            document.querySelector('[data-employee-empty]').hidden = visible !== 0;
        };
        employeeSearch?.addEventListener('input', applyEmployeeFilters);
        employeeFilter?.addEventListener('change', applyEmployeeFilters);

        const reopenEmployee = document.querySelector('[data-reopen-employee-form]');
        if (reopenEmployee) {
            fillEmployeeForm(JSON.parse(reopenEmployee.dataset.oldEmployee || '{}'));
        }
    }

    const dataElement = document.querySelector('#events-data');
    if (!dataElement) return;

    const events = JSON.parse(dataElement.textContent || '[]');
    const eventById = new Map(events.map((event) => [String(event.id), event]));
    const detailModal = document.querySelector('#event-detail-modal');
    const formModal = document.querySelector('#event-form-modal');
    const eventForm = document.querySelector('[data-event-form]');
    const createAction = eventForm?.action || '';
    const imageInput = eventForm?.querySelector('[data-event-images]');
    const existingImagesContainer = eventForm?.querySelector('[data-existing-event-images]');
    const newImagesContainer = eventForm?.querySelector('[data-new-event-images]');
    const imageCounter = eventForm?.querySelector('[data-event-image-counter]');
    let selectedEventId = null;
    let currentImages = [];
    let selectedNewImages = [];

    const formatDate = (value) => new Intl.DateTimeFormat('es-ES', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(value.replace(' ', 'T')));
    const toInputDate = (value) => value ? value.replace(' ', 'T').slice(0, 16) : '';
    const number = (value) => new Intl.NumberFormat('es-ES').format(Number(value || 0));
    const ticketPrice = (event, name) => event?.[`precio_${name.toLowerCase()}`]
        ?? event?.tipos_entrada?.find((ticketType) => ticketType.nombre.toLowerCase() === name.toLowerCase())?.precio
        ?? '';
    const faqList = eventForm?.querySelector('[data-faq-list]');
    const parseFaq = (text) => String(text || '').split(/\n+/).map((line) => line.trim()).filter(Boolean).map((line) => {
        const separator = line.indexOf('?');
        return separator >= 0
            ? { question: line.slice(0, separator).trim(), answer: line.slice(separator + 1).trim() }
            : { question: line, answer: '' };
    });
    const renderFaq = (items = []) => {
        if (!faqList) return;
        faqList.replaceChildren();
        const rows = items.length ? items : [{ question: '', answer: '' }];
        rows.forEach((item) => {
            const row = document.createElement('div');
            row.className = 'faq-row';
            row.innerHTML = `<label>Pregunta<input name="faq_question[]" maxlength="250" value="${String(item.question || '').replaceAll('&', '&amp;').replaceAll('"', '&quot;').replaceAll('<', '&lt;').replaceAll('>', '&gt;')}" placeholder="¿Qué quieres saber?"></label><label>Respuesta<input name="faq_answer[]" maxlength="1000" value="${String(item.answer || '').replaceAll('&', '&amp;').replaceAll('"', '&quot;').replaceAll('<', '&lt;').replaceAll('>', '&gt;')}" placeholder="Escribe la respuesta"></label><button class="faq-remove" type="button" data-faq-remove>Eliminar</button>`;
            faqList.append(row);
        });
    };
    faqList?.addEventListener('click', (event) => {
        if (!event.target.closest('[data-faq-remove]')) return;
        event.target.closest('.faq-row')?.remove();
        if (!faqList.children.length) renderFaq();
    });
    eventForm?.querySelector('[data-faq-add]')?.addEventListener('click', () => {
        const currentItems = [...faqList.querySelectorAll('.faq-row')].map((row) => ({
            question: row.querySelector('[name="faq_question[]"]').value,
            answer: row.querySelector('[name="faq_answer[]"]').value,
        }));
        renderFaq(currentItems.concat({ question: '', answer: '' }));
    });

    const remainingExistingImages = () => currentImages.filter((image) => {
        const checkbox = existingImagesContainer?.querySelector(`[value="${image.id}"]`);
        return !checkbox?.checked;
    }).length;

    const updateImageCounter = () => {
        if (!imageCounter) return;
        const total = remainingExistingImages() + selectedNewImages.length;
        imageCounter.textContent = `${total} de 5 imágenes`;
        imageCounter.classList.toggle('is-full', total === 5);
    };

    const renderNewImages = () => {
        if (!newImagesContainer) return;
        newImagesContainer.replaceChildren();
        selectedNewImages.forEach((file, fileIndex) => {
            const preview = document.createElement('span');
            preview.className = 'event-image-preview is-new';
            const image = document.createElement('img');
            const objectUrl = URL.createObjectURL(file);
            image.src = objectUrl;
            image.alt = file.name;
            image.onload = () => URL.revokeObjectURL(objectUrl);
            const label = document.createElement('small');
            label.textContent = 'Nueva';
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'event-image-remove';
            remove.title = 'Eliminar imagen';
            remove.setAttribute('aria-label', `Eliminar ${file.name}`);
            remove.textContent = '×';
            remove.addEventListener('click', () => {
                selectedNewImages.splice(fileIndex, 1);
                syncSelectedFiles();
                renderNewImages();
            });
            preview.append(image, label, remove);
            newImagesContainer.append(preview);
        });
        updateImageCounter();
    };

    const renderExistingImages = (images) => {
        currentImages = images || [];
        if (!existingImagesContainer) return;
        existingImagesContainer.replaceChildren();
        currentImages.forEach((eventImage) => {
            const label = document.createElement('label');
            label.className = 'event-image-preview';
            const image = document.createElement('img');
            image.src = eventImage.url;
            image.alt = '';
            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'eliminar_imagenes[]';
            checkbox.value = eventImage.id;
            const text = document.createElement('span');
            text.textContent = 'Eliminar';
            checkbox.addEventListener('change', () => {
                if (!checkbox.checked && remainingExistingImages() + selectedNewImages.length > 5) {
                    checkbox.checked = true;
                    window.alert('Para conservar esta imagen debes quitar alguna de las nuevas. El máximo es 5.');
                }
                label.classList.toggle('is-removed', checkbox.checked);
                updateImageCounter();
            });
            label.append(image, checkbox, text);
            existingImagesContainer.append(label);
        });
        updateImageCounter();
    };

    const syncSelectedFiles = () => {
        if (!imageInput) return;
        const transfer = new DataTransfer();
        selectedNewImages.forEach((file) => transfer.items.add(file));
        imageInput.files = transfer.files;
    };

    imageInput?.addEventListener('change', () => {
        const available = Math.max(0, 5 - remainingExistingImages());
        const incoming = [...imageInput.files];
        const knownFiles = new Set(selectedNewImages.map((file) => `${file.name}:${file.size}:${file.lastModified}`));
        const newFiles = incoming.filter((file) => {
            const key = `${file.name}:${file.size}:${file.lastModified}`;
            if (knownFiles.has(key)) return false;
            knownFiles.add(key);
            return true;
        });
        const combined = [...selectedNewImages, ...newFiles];
        if (combined.length > available) window.alert(`Solo puedes añadir ${available} imagen(es) más. El máximo es 5.`);
        selectedNewImages = combined.slice(0, available);
        syncSelectedFiles();
        renderNewImages();
    });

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
        const cover = detailModal.querySelector('[data-detail-cover]');
        const coverImage = detailModal.querySelector('[data-detail-image]');
        const coverFallback = cover.querySelector('i');
        const gallery = detailModal.querySelector('[data-detail-gallery]');
        cover.className = `event-cover theme-${(Number(event.id) % 5) + 1}`;
        coverImage.hidden = true;
        coverFallback.hidden = false;
        gallery.replaceChildren();
        if (event.imagenes?.length) {
            cover.classList.add('has-image');
            coverImage.src = event.imagenes[0].url;
            coverImage.hidden = false;
            coverFallback.hidden = true;
            event.imagenes.forEach((eventImage, index) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = index === 0 ? 'is-active' : '';
                button.setAttribute('aria-label', `Ver imagen ${index + 1}`);
                const thumbnail = document.createElement('img');
                thumbnail.src = eventImage.url;
                thumbnail.alt = '';
                button.append(thumbnail);
                button.addEventListener('click', () => {
                    coverImage.src = eventImage.url;
                    gallery.querySelectorAll('button').forEach((item) => item.classList.remove('is-active'));
                    button.classList.add('is-active');
                });
                gallery.append(button);
            });
        }
        detailModal.showModal();
    };

    const fillForm = (event = null) => {
        eventForm.reset();
        selectedNewImages = [];
        selectedEventId = event ? String(event.id) : null;
        eventForm.action = event ? `${createAction}/${event.id}` : createAction;
        formModal.querySelector('[data-form-title]').textContent = event ? 'Editar evento' : 'Nuevo evento';
        eventForm.querySelector('[name="nombre"]').value = event?.nombre || '';
        eventForm.querySelector('[name="categoria"]').value = event?.categoria || 'conciertos';
        eventForm.querySelector('[name="descripcion"]').value = event?.descripcion || '';
        eventForm.querySelector('[name="lugar"]').value = event?.lugar || '';
        eventForm.querySelector('[name="ciudad"]').value = event?.ciudad || 'Madrid';
        eventForm.querySelector('[name="fecha_inicio"]').value = toInputDate(event?.fecha_inicio);
        eventForm.querySelector('[name="fecha_fin"]').value = toInputDate(event?.fecha_fin);
        eventForm.querySelector('[name="capacidad"]').value = event?.capacidad || '';
        eventForm.querySelector('[name="estado"]').value = event?.estado || 'publicado';
        eventForm.querySelector('[name="precio_general"]').value = ticketPrice(event, 'general');
        eventForm.querySelector('[name="precio_vip"]').value = ticketPrice(event, 'vip');
        eventForm.querySelector('[name="precio_premium"]').value = ticketPrice(event, 'premium');
        eventForm.querySelector('[name="edad_minima"]').value = event?.edad_minima ?? 0;
        eventForm.querySelector('[name="lineup"]').value = event?.lineup || '';
        renderFaq(event?.faq_items || parseFaq(event?.preguntas_frecuentes));
        renderExistingImages(event?.imagenes || []);
        renderNewImages();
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
        const oldEvent = JSON.parse(reopen.dataset.oldEvent || '{}');
        const storedEvent = eventById.get(String(oldEvent.id)) || {};
        fillForm({ ...storedEvent, ...oldEvent });
    }

})();
