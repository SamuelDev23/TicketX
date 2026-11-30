(() => {
    const config = window.eventikPaymentConfig;
    if (!config) return;
    const form = document.querySelector('#redsys-pay-form');
    const panels = document.querySelectorAll('[data-payment-panel]');
    const paypalPanel = document.querySelector('#paypal-panel');
    const orderSummary = document.querySelector('.order-summary');
    const summaryTotal = orderSummary?.querySelector('.summary-total');
    if (paypalPanel && summaryTotal) summaryTotal.closest('.summary-totals')?.after(paypalPanel);
    const showError = (id, message) => { const el = document.querySelector(id); if (el) { el.textContent = message; el.hidden = false; } };
    const post = async (url, values = {}) => {
        const body = new URLSearchParams({ csrf_test_name: config.csrf, ...config.quantities, ...values });
        const response = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded', Accept: 'application/json' }, body });
        const data = await response.json();
        if (!response.ok) throw new Error(data.error || 'No se pudo procesar el pago.');
        return data;
    };
    document.querySelectorAll('.payment-methods input').forEach((input) => input.addEventListener('change', () => {
        document.querySelectorAll('.payment-methods label').forEach((label) => label.classList.toggle('is-selected', label.querySelector('input') === input));
        panels.forEach((panel) => {
            const active = panel.dataset.paymentPanel === input.value;
            window.clearTimeout(Number(panel.dataset.hideTimer || 0));
            if (active) {
                panel.hidden = false;
                panel.classList.remove('is-payment-leaving');
                panel.classList.add('is-payment-entering');
                window.requestAnimationFrame(() => panel.classList.remove('is-payment-entering'));
            } else {
                panel.classList.add('is-payment-leaving');
                panel.dataset.hideTimer = String(window.setTimeout(() => {
                    panel.hidden = true;
                    panel.classList.remove('is-payment-leaving');
                }, 240));
            }
        });
        if (form) form.hidden = input.value !== 'redsys';
    }));
    let paypalReservationId = null;
    const initPayPal = () => {
        if (!config.paypalReady || !window.paypal?.Buttons) return;
        window.paypal.Buttons({
            style: { layout: 'vertical', shape: 'rect', label: 'paypal' },
            createOrder: async () => { const result = await post(config.paypalCreateUrl); paypalReservationId = result.reservation_id; return result.id; },
            onApprove: async (data) => { try { const result = await post(config.paypalCaptureUrl, { order_id: data.orderID, reservation_id: paypalReservationId }); window.location.href = result.redirect; } catch (error) { showError('#paypal-error', error.message); } },
            onCancel: async () => { if (paypalReservationId) await post(config.paypalCancelUrl, { reservation_id: paypalReservationId }).catch(() => {}); },
            onError: (error) => showError('#paypal-error', error.message || 'PayPal no pudo completar el pago.'),
        }).render('#paypal-button-container');
    };
    window.addEventListener('load', initPayPal);
})();
