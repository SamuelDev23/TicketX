(() => {
    const form = document.querySelector('#contact-form');
    const message = document.querySelector('#contact-message');
    const counter = document.querySelector('#contact-counter');
    const status = document.querySelector('#contact-form-status');

    if (!form) return;

    const submitButton = form.querySelector('.contact-submit');

    const updateCounter = () => {
        counter.textContent = `${message.value.length} / 500`;
    };

    message.addEventListener('input', updateCounter);
    form.addEventListener('submit', (event) => {
        if (!form.reportValidity()) {
            event.preventDefault();
            return;
        }

        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
        submitButton.lastChild.textContent = ' Enviando...';
    });
})();
