(() => {
    'use strict';

    const grid = document.getElementById('archive-grid');
    const dataElement = document.getElementById('events-data');
    if (!grid || !dataElement) return;

    const { events } = JSON.parse(dataElement.textContent);
    const eventById = new Map(events.map((event) => [event.id, event]));
    const cards = [...grid.querySelectorAll('[data-event-card]')];
    const cardById = new Map(cards.map((card) => [card.dataset.eventCard, card]));
    const searchForm = document.getElementById('archive-search');
    const searchInput = document.getElementById('archive-search-input');
    const filtersForm = document.getElementById('archive-filters-form');
    const priceInput = document.getElementById('archive-price');
    const priceValue = document.getElementById('archive-price-value');
    const sortInput = document.getElementById('archive-sort');
    const resultsCount = document.getElementById('archive-results-count');
    const resultsCountNumber = document.getElementById('archive-results-count-number');
    const emptyState = document.getElementById('archive-empty');
    const pagination = document.getElementById('archive-pagination');
    const activeFilters = document.getElementById('archive-active-filters');
    const activeChips = document.getElementById('archive-active-chips');
    const perPage = 9;
    let currentPage = 1;
    let searchTerm = '';

    const normalize = (value) => String(value).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    const checkedValues = (name) => [...filtersForm.querySelectorAll(`input[name="${name}"]:checked`)].map((input) => input.value);
    const localDate = (date) => new Date(`${date}T12:00:00`);
    const isoDate = (date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;

    function dateRange(preset) {
        if (!preset) return null;
        const today = new Date();
        today.setHours(12, 0, 0, 0);
        if (preset === 'today') return [isoDate(today), isoDate(today)];
        if (preset === 'month') {
            const last = new Date(today.getFullYear(), today.getMonth() + 1, 0, 12);
            return [isoDate(today), isoDate(last)];
        }
        const saturday = new Date(today);
        const daysUntilSaturday = (6 - today.getDay() + 7) % 7;
        saturday.setDate(today.getDate() + daysUntilSaturday);
        const sunday = new Date(saturday);
        sunday.setDate(saturday.getDate() + 1);
        return [isoDate(saturday), isoDate(sunday)];
    }

    function getFilteredEvents() {
        const categories = checkedValues('category[]');
        const cities = checkedValues('city[]');
        const datePreset = filtersForm.querySelector('input[name="datePreset"]:checked')?.value || '';
        const range = dateRange(datePreset);
        const maxPrice = Number(priceInput.value);
        const query = normalize(searchTerm.trim());

        return events.filter((event) => {
            const text = normalize([event.title, event.city, event.venue, event.label, event.category, event.description].join(' '));
            const eventStart = event.starts_at;
            const eventEnd = event.ends_at || event.starts_at;
            const matchesDate = !range || (eventEnd >= range[0] && eventStart <= range[1]);
            return (!query || text.includes(query))
                && (!categories.length || categories.includes(event.category))
                && (!cities.length || cities.includes(event.city))
                && matchesDate
                && Number(event.price) <= maxPrice;
        });
    }

    function sortEvents(items) {
        const sorted = [...items];
        switch (sortInput.value) {
            case 'date-asc': sorted.sort((a, b) => a.starts_at.localeCompare(b.starts_at)); break;
            case 'date-desc': sorted.sort((a, b) => b.starts_at.localeCompare(a.starts_at)); break;
            case 'price-asc': sorted.sort((a, b) => a.price - b.price); break;
            case 'price-desc': sorted.sort((a, b) => b.price - a.price); break;
            case 'title-asc': sorted.sort((a, b) => a.title.localeCompare(b.title, 'es')); break;
            default: break;
        }
        return sorted;
    }

    function removeFilter(type, value = '') {
        if (type === 'search') { searchTerm = ''; searchInput.value = ''; }
        if (type === 'category' || type === 'city') filtersForm.querySelector(`input[name="${type}[]"][value="${CSS.escape(value)}"]`).checked = false;
        if (type === 'date') { const input = filtersForm.querySelector('input[name="datePreset"]:checked'); if (input) input.checked = false; }
        if (type === 'price') { priceInput.value = priceInput.max; priceValue.textContent = priceInput.value; }
        currentPage = 1;
        render();
    }

    function createChip(label, type, value = '', icon = 'close') {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'filter-chip';
        button.innerHTML = `<span>${label}</span><span class="material-symbols-rounded" aria-hidden="true">${icon}</span>`;
        button.setAttribute('aria-label', `Quitar filtro ${label}`);
        button.addEventListener('click', () => removeFilter(type, value));
        activeChips.appendChild(button);
    }

    function renderActiveFilters() {
        activeChips.replaceChildren();
        if (searchTerm.trim()) createChip(`“${searchTerm.trim()}”`, 'search');
        checkedValues('category[]').forEach((value) => createChip(filtersForm.querySelector(`input[name="category[]"][value="${CSS.escape(value)}"]`).closest('label').innerText.trim(), 'category', value));
        checkedValues('city[]').forEach((value) => createChip(value, 'city', value));
        const datePreset = filtersForm.querySelector('input[name="datePreset"]:checked');
        if (datePreset) createChip(datePreset.closest('label').innerText.trim(), 'date');
        if (Number(priceInput.value) < Number(priceInput.max)) createChip(`Hasta ${priceInput.value} €`, 'price');
        activeFilters.hidden = activeChips.childElementCount === 0;
    }

    function renderPagination(totalPages) {
        pagination.replaceChildren();
        if (totalPages <= 1) return;
        const addButton = (label, page, disabled = false, wide = false) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = disabled;
            if (wide) button.classList.add('pagination-wide');
            if (page === currentPage && !wide) button.setAttribute('aria-current', 'page');
            button.setAttribute('aria-label', wide ? `${label}, página ${page}` : `Página ${page}`);
            button.addEventListener('click', () => { currentPage = page; render(); document.getElementById('catalogo').scrollIntoView({ behavior: 'smooth' }); });
            pagination.appendChild(button);
        };
        addButton('‹ Anterior', Math.max(1, currentPage - 1), currentPage === 1, true);
        for (let page = 1; page <= totalPages; page++) addButton(String(page), page);
        addButton('Siguiente ›', Math.min(totalPages, currentPage + 1), currentPage === totalPages, true);
    }

    function render() {
        const filtered = sortEvents(getFilteredEvents());
        const total = filtered.length;
        const totalPages = Math.ceil(total / perPage);
        currentPage = Math.max(1, Math.min(currentPage, totalPages || 1));
        const visibleIds = new Set(filtered.slice((currentPage - 1) * perPage, currentPage * perPage).map((event) => event.id));
        cards.forEach((card) => { card.hidden = !visibleIds.has(card.dataset.eventCard); });
        filtered.forEach((event) => { const card = cardById.get(event.id); if (card) grid.appendChild(card); });
        resultsCount.textContent = `${total} ${total === 1 ? 'evento disponible' : 'eventos disponibles'}`;
        resultsCountNumber.textContent = total;
        emptyState.hidden = total !== 0;
        renderActiveFilters();
        renderPagination(totalPages);
    }

    function resetFilters() {
        filtersForm.reset();
        searchTerm = '';
        searchInput.value = '';
        priceInput.value = priceInput.max;
        priceValue.textContent = priceInput.value;
        currentPage = 1;
        render();
    }

    searchForm.addEventListener('submit', (event) => { event.preventDefault(); searchTerm = searchInput.value; currentPage = 1; render(); document.getElementById('catalogo').scrollIntoView({ behavior: 'smooth' }); });
    filtersForm.addEventListener('submit', (event) => { event.preventDefault(); currentPage = 1; render(); });
    filtersForm.addEventListener('reset', (event) => { event.preventDefault(); resetFilters(); });
    priceInput.addEventListener('input', () => { priceValue.textContent = priceInput.value; });
    sortInput.addEventListener('change', () => { currentPage = 1; render(); });
    document.getElementById('archive-clear-active').addEventListener('click', resetFilters);

    document.querySelectorAll('.category-menu [data-category]').forEach((button) => button.addEventListener('click', () => {
        filtersForm.querySelectorAll('input[name="category[]"]').forEach((input) => { input.checked = input.value === button.dataset.category; });
        currentPage = 1;
        render();
        document.getElementById('catalogo').scrollIntoView({ behavior: 'smooth' });
    }));

    const params = new URLSearchParams(window.location.search);
    if (params.has('q')) { searchTerm = params.get('q') || ''; searchInput.value = searchTerm; }
    if (params.has('category')) { const input = filtersForm.querySelector(`input[name="category[]"][value="${CSS.escape(params.get('category') || '')}"]`); if (input) input.checked = true; }
    render();
})();
