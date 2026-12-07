(() => {
    const form = document.querySelector('#contact-form');
    const message = document.querySelector('#contact-message');
    const counter = document.querySelector('#contact-counter');
    const status = document.querySelector('#contact-form-status');

    if (!form) return;

    const updateCounter = () => {
        counter.textContent = `${message.value.length} / 500`;
    };

    message.addEventListener('input', updateCounter);
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!form.reportValidity()) return;

        status.textContent = 'Gracias por escribirnos. Hemos recibido tu mensaje.';
        form.reset();
        updateCounter();
    });
})();
