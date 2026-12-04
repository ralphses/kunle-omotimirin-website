document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#contact-form');
    if (!form) return;

    form.addEventListener('submit', () => {
        if (!form.checkValidity()) return;

        const button = form.querySelector('button[type="submit"]');
        if (!button) return;

        button.disabled = true;
        button.setAttribute('aria-disabled', 'true');
        button.dataset.originalLabel = button.innerHTML;
        button.innerHTML = 'Sending…';
        form.setAttribute('aria-busy', 'true');
    });
});
