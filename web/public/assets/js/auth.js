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
            if (form.dataset.authForm === 'login') return;

            const message = form.querySelector('.form-message');
            message.classList.remove('is-visible', 'is-success');
            if (!form.reportValidity()) return;

            if (form.elements.password.value !== form.elements.password_confirmation.value) {
                event.preventDefault();
                message.textContent = 'Las contraseñas no coinciden.';
                message.classList.add('is-visible');
                form.elements.password_confirmation.focus();
            }
        });
    });

    const showGoogleError = (message) => {
        document.querySelectorAll('.google-message').forEach((element) => {
            element.textContent = message;
            element.classList.add('is-visible');
        });
    };

    const csrfField = document.querySelector('input[name^="csrf"]');
    let googleTokenClient = null;

    const sendGoogleToken = async (accessToken) => {
        const button = document.querySelector('.google-custom-button');
        const body = new URLSearchParams({
            access_token: accessToken,
            mode: button.dataset.googleMode || 'login',
            ...(csrfField ? { [csrfField.name]: csrfField.value } : {}),
        });

        try {
            const result = await fetch(button.dataset.googleEndpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json' },
                body,
            });
            const data = await result.json();

            if (!result.ok || !data.ok) {
                if (data.redirect) {
                    window.location.href = data.redirect;
                    return;
                }
                showGoogleError(data.message || 'No se pudo iniciar sesión con Google.');
                return;
            }

            window.location.href = data.redirect;
        } catch (error) {
            showGoogleError('No se pudo conectar con el servidor. Inténtalo de nuevo.');
        }
    };

    const initGoogle = () => {
        if (!window.google?.accounts?.oauth2) return false;

        const button = document.querySelector('.google-custom-button');
        if (!button) return true;
        const clientId = button.dataset.googleClientId;

        if (!clientId) {
            showGoogleError('Configura google.clientId en el archivo .env para activar Google.');
            return true;
        }

        googleTokenClient = window.google.accounts.oauth2.initTokenClient({
            client_id: clientId,
            scope: 'openid email profile',
            callback: (tokenResponse) => {
                if (tokenResponse.error || !tokenResponse.access_token) {
                    showGoogleError('Google no devolvió un token válido.');
                    return;
                }
                sendGoogleToken(tokenResponse.access_token);
            },
        });

        button.addEventListener('click', () => {
            if (!googleTokenClient) {
                showGoogleError('Google todavía no ha terminado de cargar.');
                return;
            }
            googleTokenClient.requestAccessToken({ prompt: 'select_account' });
        });

        return true;
    };

    if (!initGoogle()) {
        window.addEventListener('load', initGoogle, { once: true });
    }
})();
