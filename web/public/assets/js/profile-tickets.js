(() => {
    const modal = document.querySelector('#ticket-modal');
    if (!modal) return;
    const page = document.querySelector('.tickets-page');
    const assetsBase = page?.dataset.assetsBase || '/assets/images/';
    const $ = (id) => document.getElementById(id);
    const put = (id, value) => { const el = $(id); if (el) el.textContent = value; };
    document.querySelectorAll('.ticket-view').forEach((button) => button.addEventListener('click', () => {
        const ticket = JSON.parse(button.dataset.ticket);
        $('modal-event-image').src = `${assetsBase}${ticket.image}`;
        $('modal-event-image').alt = ticket.title;
        put('modal-category', ticket.category); put('modal-event-title', ticket.title); put('modal-date', ticket.date); put('modal-city', ticket.city); put('modal-quantity', `${ticket.quantity} ${ticket.quantity === 1 ? 'entrada' : 'entradas'}`); put('modal-ticket-type', ticket.ticket_type); put('modal-ticket-type-2', ticket.ticket_type); put('preview-title', ticket.title); put('preview-type', ticket.ticket_type); put('preview-code', `#${ticket.code}-1`); put('preview-date', ticket.date); put('preview-city', ticket.city);
        $('modal-ticket-row-2').hidden = ticket.quantity < 2;
        document.querySelectorAll('.modal-ticket-row').forEach((row, index) => {
            row.classList.toggle('is-selected', index === 0);
            row.onclick = () => {
                document.querySelectorAll('.modal-ticket-row').forEach((item) => item.classList.remove('is-selected'));
                row.classList.add('is-selected');
                put('preview-code', `#${ticket.code}-${index + 1}`);
            };
        });
        modal.showModal();
    }));
    document.querySelectorAll('[data-ticket-close]').forEach((button) => button.addEventListener('click', () => modal.close()));
    modal.addEventListener('click', (event) => { if (event.target === modal) modal.close(); });
    document.querySelectorAll('[data-ticket-filter]').forEach((button) => button.addEventListener('click', () => {
        document.querySelectorAll('[data-ticket-filter]').forEach((tab) => tab.classList.toggle('is-active', tab === button));
        document.querySelectorAll('[data-ticket-status]').forEach((card) => { card.hidden = button.dataset.ticketFilter === 'past'; });
    }));
    modal.querySelector('[data-ticket-download]')?.addEventListener('click', () => window.print());
    modal.querySelector('[data-ticket-share]')?.addEventListener('click', async () => {
        if (navigator.share) await navigator.share({ title: 'Entrada Eventik', text: $('preview-title')?.textContent || 'Mi entrada Eventik' });
    });
})();
