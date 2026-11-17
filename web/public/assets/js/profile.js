(() => {
    const form = document.querySelector('#profile-form');
    const status = document.querySelector('#profile-status');

    if (!form) return;

    document.querySelectorAll('[data-profile-notice]').forEach((button) => {
        button.addEventListener('click', () => {
            status.textContent = button.dataset.profileNotice;
        });
    });
})();
