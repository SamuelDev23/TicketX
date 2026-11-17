(() => {
    'use strict';

    document.querySelectorAll('.password-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const input = button.closest('.auth-field').querySelector('input');
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            button.querySelector('.material-symbols-rounded').textContent = visible ? 'visibility_off' : 'visibility';
            button.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');
        });
    });

    document.querySelectorAll('[data-auth-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const message = form.querySelector('.form-message');
            message.classList.remove('is-visible', 'is-success');

            if (!form.reportValidity()) return;

            if (form.dataset.authForm === 'register') {
                const password = form.elements.password.value;
                const confirmation = form.elements.password_confirmation.value;
                if (password !== confirmation) {
                    message.textContent = 'Las contraseñas no coinciden.';
                    message.classList.add('is-visible');
                    form.elements.password_confirmation.focus();
                    return;
                }
            }

            message.textContent = form.dataset.authForm === 'login'
                ? 'La interfaz está lista. La autenticación se conectará más adelante.'
                : 'El formulario está listo. El registro se conectará más adelante.';
            message.classList.add('is-visible', 'is-success');
        });
    });
})();
