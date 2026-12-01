const compose = document.querySelector('[data-institution-compose]');
if (compose) {
    const recipientType = compose.elements.recipient_type;
    const updateRecipient = () => {
        const isSupport = recipientType.value === 'Support';
        for (const field of compose.querySelectorAll('[data-direct-only]')) {
            field.hidden = isSupport;
            field.querySelector('input, select').disabled = isSupport;
        }
        compose.elements.email.required = !isSupport;
        compose.elements.body.required = isSupport;
    };
    recipientType.addEventListener('change', updateRecipient);
    updateRecipient();
}

const attach = document.querySelector('.institution-attachment-control input');
attach?.addEventListener('change', () => {
    const control = attach.closest('label');
    control.classList.toggle('has-file', attach.files.length > 0);
    control.title = attach.files[0]?.name ?? 'Attach a file';
});

const history = document.querySelector('.institution-message-history');
if (history && !new URLSearchParams(window.location.search).has('history')) {
    history.scrollTop = history.scrollHeight;
}
