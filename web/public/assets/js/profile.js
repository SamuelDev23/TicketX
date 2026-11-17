(() => {
    const form = document.querySelector('#profile-form');
    const status = document.querySelector('#profile-status');
    const avatarInput = document.querySelector('#profile-avatar-input');
    const avatar = document.querySelector('.profile-avatar');

    if (!form) return;

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!form.reportValidity()) return;
        status.textContent = 'Cambios guardados. Se conectarán a tu cuenta cuando habilitemos la persistencia.';
    });

    avatarInput?.addEventListener('change', () => {
        const file = avatarInput.files?.[0];
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.addEventListener('load', () => {
            avatar.innerHTML = `<img src="${reader.result}" alt="Avatar actualizado">`;
        });
        reader.readAsDataURL(file);
    });

    document.querySelectorAll('[data-profile-notice]').forEach((button) => {
        button.addEventListener('click', () => {
            status.textContent = button.dataset.profileNotice;
        });
    });
})();
