(() => {
    const menu = document.querySelector('#family-sidebar');
    const toggle = document.querySelector('#menu-toggle');
    const content = document.querySelectorAll('main, .valynk-nav, #site-footer');
    const backdrop = document.querySelector('#menu-backdrop');
    const compact = matchMedia('(max-width: 900px)');
    let previousFocus = null;
    document.body.classList.add('interactive');

    function showMenu(open) {
        if (open && !menu.classList.contains('open')) {
            previousFocus = document.activeElement;
        }
        menu.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', String(open));
        content.forEach(element => { element.inert = open; });
        backdrop.hidden = !open;
        toggle.parentElement.inert = open;
        if (open) {
            menu.setAttribute('role', 'dialog');
            menu.setAttribute('aria-modal', 'true');
            menu.querySelector('[aria-current]')?.focus();
        } else if (compact.matches) {
            menu.removeAttribute('role');
            menu.removeAttribute('aria-modal');
            (previousFocus instanceof HTMLElement ? previousFocus : toggle).focus();
        }
    }

    document.querySelector('#close-family-menu').addEventListener('click', () => showMenu(false));
    backdrop.addEventListener('click', () => showMenu(false));
    toggle.addEventListener('click', () => showMenu(!menu.classList.contains('open')));
    compact.addEventListener('change', () => showMenu(false));
    document.addEventListener('keydown', event => {
        if (!menu.classList.contains('open')) return;
        if (event.key === 'Escape') {
            showMenu(false);
            return;
        }
        if (event.key === 'Tab') {
            const focusable = [...menu.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')]
                .filter(element => !element.hidden && element.offsetParent !== null);
            if (!focusable.length) return;
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
    menu.querySelector('[aria-current]')?.scrollIntoView({block: 'nearest'});
    document.querySelector('[data-print]')?.addEventListener('click', () => window.print());
    document.querySelector('[data-copy]')?.addEventListener('click', async () => {
        const link = document.getElementById('share-link');
        const status = document.getElementById('copy-status');
        try {
            await navigator.clipboard.writeText(link.value);
            status.textContent = 'Program link copied.';
        } catch {
            link.select();
            status.textContent = 'Copy the selected link using your device’s copy command.';
        }
    });
})();

document.querySelectorAll('[data-learning-profile]').forEach(form => {
    const curriculum = form.elements.curriculum;
    const grade = form.elements.grade;
    function showStages() {
        grade.querySelectorAll('optgroup').forEach(group => {
            group.hidden = group.disabled = group.label !== curriculum.value;
        });
    }
    curriculum.addEventListener('change', () => {
        grade.selectedIndex = 0;
        showStages();
    });
    showStages();
});

document.querySelector('[data-profile-search]')?.addEventListener('input', event => {
    const query = event.target.value.trim().toLowerCase();
    const profiles = document.querySelectorAll('[data-profile-name]');
    profiles.forEach(profile => {
        profile.hidden = !profile.dataset.profileName.toLowerCase().includes(query);
    });
    document.querySelector('[data-no-profiles]').hidden = [...profiles].some(profile => !profile.hidden);
});

document.querySelectorAll('[data-open-dialog]').forEach(button => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.openDialog);
        if (dialog instanceof HTMLDialogElement) dialog.showModal();
    });
});

document.querySelectorAll('dialog [data-close-dialog]').forEach(button => {
    button.addEventListener('click', () => {
        const dialog = button.closest('dialog');
        if (dialog instanceof HTMLDialogElement) dialog.close();
    });
});
