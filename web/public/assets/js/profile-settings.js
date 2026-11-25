(() => {
    const modal = document.querySelector('[data-delete-account-modal]');
    const open = document.querySelector('[data-delete-account-open]');
    const cancel = document.querySelector('[data-delete-account-cancel]');
    if (!modal || !open) return;

    open.addEventListener('click', () => modal.showModal());
    cancel?.addEventListener('click', () => modal.close());
    modal.addEventListener('click', (event) => {
        if (event.target === modal) modal.close();
    });
})();
