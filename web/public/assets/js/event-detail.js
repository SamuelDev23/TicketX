(() => {
    'use strict';

    const mainImage = document.getElementById('event-main-image');
    document.querySelectorAll('[data-gallery-image]').forEach((button) => {
        button.addEventListener('click', () => {
            mainImage.src = button.dataset.galleryImage;
            document.querySelectorAll('[data-gallery-image]').forEach((item) => item.classList.toggle('is-active', item === button));
        });
    });

    const shareButton = document.querySelector('[data-share-event]');
    shareButton?.addEventListener('click', async () => {
        const shareData = {
            title: document.title,
            text: `Descubre ${document.getElementById('event-title')?.textContent.trim() || 'este evento'}`,
            url: window.location.href,
        };

        try {
            if (navigator.share) {
                await navigator.share(shareData);
                return;
            }
            await navigator.clipboard.writeText(shareData.url);
            shareButton.setAttribute('aria-label', 'Enlace copiado');
            window.setTimeout(() => shareButton.setAttribute('aria-label', 'Compartir evento'), 1800);
        } catch (error) {
            if (error?.name !== 'AbortError') window.prompt('Copia este enlace para compartir el evento:', shareData.url);
        }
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

    const faqPanel = document.querySelector('[data-panel="questions"]');
    const faqText = faqPanel?.querySelector('p')?.textContent.trim() || '';
    if (faqPanel && faqText) {
        const accordion = document.createElement('div');
        accordion.className = 'faq-accordion';
        faqText.split(/\n+/).map((line) => line.trim()).filter(Boolean).forEach((line, index) => {
            const questionMark = line.indexOf('?');
            const question = questionMark >= 0 ? line.slice(0, questionMark + 1).trim() : `Pregunta frecuente ${index + 1}`;
            const answer = questionMark >= 0 ? line.slice(questionMark + 1).trim() : line;
            const item = document.createElement('details');
            item.className = 'faq-item';
            if (index === 0) item.open = true;
            const summary = document.createElement('summary');
            summary.textContent = question;
            const answerElement = document.createElement('p');
            answerElement.textContent = answer || 'Consulta esta información con la organización del evento.';
            item.append(summary, answerElement);
            summary.addEventListener('click', (event) => {
                event.preventDefault();
                if (item.dataset.animating === 'true') return;
                item.dataset.animating = 'true';
                const startHeight = item.offsetHeight;
                const opening = !item.open;
                if (opening) item.open = true;
                const endHeight = opening ? item.scrollHeight : summary.offsetHeight;
                const animation = item.animate(
                    [{ height: `${startHeight}px` }, { height: `${endHeight}px` }],
                    { duration: 280, easing: 'cubic-bezier(.2,.7,.2,1)' },
                );
                animation.onfinish = () => {
                    item.open = opening;
                    item.style.height = '';
                    item.dataset.animating = 'false';
                };
            });
            accordion.append(item);
        });
        faqPanel.querySelector('p')?.replaceWith(accordion);
    }
})();
