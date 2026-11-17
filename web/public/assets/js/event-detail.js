(() => {
    'use strict';

    const mainImage = document.getElementById('event-main-image');
    document.querySelectorAll('[data-gallery-image]').forEach((button) => {
        button.addEventListener('click', () => {
            mainImage.src = button.dataset.galleryImage;
            document.querySelectorAll('[data-gallery-image]').forEach((item) => item.classList.toggle('is-active', item === button));
        });
    });

    const favorite = document.getElementById('favorite-event');
    favorite.addEventListener('click', () => {
        const active = favorite.getAttribute('aria-pressed') !== 'true';
        favorite.setAttribute('aria-pressed', String(active));
        favorite.querySelector('.material-symbols-rounded').style.fontVariationSettings = active ? "'FILL' 1" : "'FILL' 0";
    });

    const ticketTypes = [...document.querySelectorAll('.ticket-type')];
    const updateSummary = () => {
        let count = 0;
        let total = 0;
        ticketTypes.forEach((row) => {
            const quantity = Number(row.querySelector('output').textContent);
            count += quantity;
            total += quantity * Number(row.dataset.ticketPrice);
        });
        document.getElementById('ticket-count').textContent = `${count} ${count === 1 ? 'entrada' : 'entradas'}`;
        document.getElementById('ticket-total').textContent = `${total} €`;
        document.getElementById('buy-tickets').disabled = count === 0;
    };
    document.querySelectorAll('[data-quantity]').forEach((button) => button.addEventListener('click', () => {
        const output = button.parentElement.querySelector('output');
        const current = Number(output.textContent);
        output.textContent = String(Math.max(0, Math.min(10, current + (button.dataset.quantity === 'plus' ? 1 : -1))));
        updateSummary();
    }));

    document.getElementById('buy-tickets').addEventListener('click', () => {
        const button = document.getElementById('buy-tickets');
        const params = new URLSearchParams();
        ticketTypes.forEach((row) => params.set(row.dataset.ticketKey, row.querySelector('output').textContent));
        window.location.assign(`${button.dataset.checkoutUrl}?${params.toString()}`);
    });

    document.querySelectorAll('[data-tab]').forEach((tab) => tab.addEventListener('click', () => {
        document.querySelectorAll('[data-tab]').forEach((button) => button.classList.toggle('is-active', button === tab));
        document.querySelectorAll('[data-panel]').forEach((panel) => { panel.hidden = panel.dataset.panel !== tab.dataset.tab; });
    }));
})();
