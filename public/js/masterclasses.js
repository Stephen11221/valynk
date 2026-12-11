const sponsorship = document.querySelector('[data-sponsorship]');

if (sponsorship) {
    const beneficiaries = sponsorship.querySelector('[name="beneficiaries"]');
    const creditsPerPerson = sponsorship.querySelector('[name="credits_per_beneficiary"]');
    const rate = Number(sponsorship.dataset.rate);
    const discount = Number(sponsorship.dataset.discount);
    const formatNumber = new Intl.NumberFormat('en-KE');
    const totals = Object.fromEntries(
        [...document.querySelectorAll('[data-summary]')].map((element) => [element.dataset.summary, element])
    );

    const update = () => {
        const credits = beneficiaries.validity.valid ? beneficiaries.valueAsNumber * Number(creditsPerPerson.value) : 0;
        const standard = credits * rate;
        const savings = Math.floor(standard * discount / 100);
        totals.credits.textContent = formatNumber.format(credits);
        totals.standard.textContent = 'KSh ' + formatNumber.format(standard);
        totals.savings.textContent = 'KSh ' + formatNumber.format(savings);
        totals.total.textContent = 'KSh ' + formatNumber.format(standard - savings);
    };

    sponsorship.addEventListener('input', update);
    update();
}

document.querySelectorAll('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copy);
            button.textContent = 'Link copied';
        } catch {
            button.closest('.mc-actions').previousElementSibling.querySelector('input').select();
            button.textContent = 'Select and copy link';
        }
    });
});

document.querySelector('[data-print]')?.addEventListener('click', () => window.print());
