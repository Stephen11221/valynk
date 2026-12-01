for (const toggle of document.querySelectorAll('[data-password-visibility]')) {
    const input = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!input) continue;
    const label = toggle.getAttribute('aria-label');

    toggle.addEventListener('click', () => {
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(visible));
        toggle.setAttribute('aria-label', visible ? label.replace(/^Show /, 'Hide ') : label);
        toggle.querySelector('i')?.classList.toggle('fa-eye-slash', visible);
        toggle.querySelector('i')?.classList.toggle('fa-eye', !visible);
    });
}
