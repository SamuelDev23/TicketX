(() => {
    const modal = document.querySelector('#ticket-modal');
    if (!modal) return;
    const page = document.querySelector('.tickets-page');
    const assetsBase = page?.dataset.assetsBase || '/assets/images/';
    const $ = (id) => document.getElementById(id);
    const put = (id, value) => { const el = $(id); if (el) el.textContent = value; };
    let activeTicket = null;
    let activeTicketIndex = 0;
    document.querySelectorAll('[data-profile-notice]').forEach((button) => button.addEventListener('click', () => {
        window.location.assign('/perfil/configuracion');
    }));
    document.querySelectorAll('.ticket-view').forEach((button) => button.addEventListener('click', () => {
        const ticket = JSON.parse(button.dataset.ticket);
        activeTicket = ticket;
        activeTicketIndex = 0;
        ticket.code = ticket.codes?.[0] || '';
        ticket.qr = ticket.qrs?.[0] || '';
        const ticketList = document.querySelector('.modal-ticket-list');
        ticketList?.querySelectorAll('.modal-ticket-row').forEach((row) => row.remove());
        ticket.codes?.forEach((code, index) => {
            const row = document.createElement('button');
            row.className = `modal-ticket-row${index === 0 ? ' is-selected' : ''}`;
            row.type = 'button';
            row.innerHTML = `<span class="material-symbols-rounded">confirmation_number</span><span>${ticket.ticket_types?.[index] || ticket.ticket_type}</span> #${index + 1} <span class="material-symbols-rounded">chevron_right</span>`;
            ticketList?.append(row);
        });
        $('modal-event-image').src = `${assetsBase}${ticket.image}`;
        $('modal-event-image').alt = ticket.title;
        put('modal-category', ticket.category); put('modal-event-title', ticket.title); put('modal-date', ticket.date); put('modal-city', ticket.city); put('modal-quantity', `${ticket.quantity} ${ticket.quantity === 1 ? 'entrada' : 'entradas'}`); put('modal-ticket-type', ticket.ticket_type); put('modal-ticket-type-2', ticket.ticket_type); put('preview-title', ticket.title); put('preview-type', ticket.ticket_type); put('preview-code', `#${ticket.code}-1`); put('preview-date', ticket.date); put('preview-city', ticket.city);
        let qr = document.getElementById('preview-qr') || document.querySelector('.ticket-qr');
        if (qr && qr.tagName !== 'IMG') {
            const image = document.createElement('img');
            image.className = 'ticket-qr ticket-qr-real';
            qr.replaceWith(image);
            qr = image;
        }
        if (qr) { qr.id = 'preview-qr'; qr.src = ticket.qr; qr.alt = `Código QR de la entrada ${ticket.code}`; }
        document.querySelectorAll('.modal-ticket-row').forEach((row, index) => {
            row.classList.toggle('is-selected', index === 0);
            row.onclick = () => {
                activeTicketIndex = index;
                document.querySelectorAll('.modal-ticket-row').forEach((item) => item.classList.remove('is-selected'));
                row.classList.add('is-selected');
                put('preview-code', `#${ticket.code}-${index + 1}`);
                put('preview-type', ticket.ticket_types?.[index] || ticket.ticket_type);
                const selectedQr = document.getElementById('preview-qr');
                if (selectedQr && ticket.qrs?.[index]) selectedQr.src = ticket.qrs[index];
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
    const downloadButton = modal.querySelector('.ticket-modal-actions .button-outline');
    downloadButton?.addEventListener('click', () => {
        if (!activeTicket) return;
        const printWindow = window.open('', '_blank', 'width=760,height=900');
        if (!printWindow) return;
        const safe = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char]));
        printWindow.document.write(`<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Entrada - ${safe(activeTicket.title)}</title><style>body{margin:0;padding:40px;background:#f5f1ff;color:#17143d;font-family:Arial,sans-serif}.ticket{width:520px;margin:auto;background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 12px 30px #27105a22}.brand{padding:22px;text-align:center;color:#fff;background:#5d16f5;font-size:24px;font-weight:800}.content{padding:28px;text-align:center}.category{display:inline-block;padding:7px 14px;border-radius:999px;color:#5d16f5;background:#eee7ff;font-weight:700}.content h1{margin:18px 0 8px;font-size:28px}.meta{color:#5b5578;line-height:1.7}.qr{display:block;width:230px;height:230px;margin:24px auto 14px}.code{font-weight:800;letter-spacing:.08em}.footer{margin-top:25px;padding-top:18px;border-top:2px dashed #ddd3f5;color:#6c668a;font-size:13px}@media print{body{padding:0;background:#fff}.ticket{width:100%;box-shadow:none}}</style></head><body><article class="ticket"><div class="brand">Eventik · Entrada</div><div class="content"><span class="category">${safe(activeTicket.category)}</span><h1>${safe(activeTicket.title)}</h1><div class="meta">${safe(activeTicket.date)}<br>${safe(activeTicket.city)}<br>${safe(activeTicket.ticket_type)}</div><img class="qr" src="${safe(activeTicket.qr)}" alt="Código QR"><div class="code">${safe(activeTicket.code)}</div><div class="footer">Presenta este código QR en el acceso al evento.</div></div></article><script>window.onload=()=>window.print();<\/script></body></html>`);
        printWindow.document.close();
    });
    modal.querySelector('.ticket-modal-actions .button-primary')?.addEventListener('click', async (event) => {
        if (!activeTicket) return;
        const type = $('preview-type')?.textContent || activeTicket.ticket_type || 'Entrada';
        const shareUrl = activeTicket.share_urls?.[activeTicketIndex] || window.location.href;
        try {
            if (navigator.clipboard) {
                await navigator.clipboard.writeText(shareUrl);
                event.currentTarget.classList.add('is-shared');
                window.setTimeout(() => event.currentTarget.classList.remove('is-shared'), 1600);
            } else {
                window.prompt('Copia esta URL para compartir tu entrada:', shareUrl);
            }
        } catch (error) {
            if (error?.name !== 'AbortError') window.prompt('Copia esta URL para compartir tu entrada:', shareUrl);
        }
    });
})();
