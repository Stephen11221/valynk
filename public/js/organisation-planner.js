(() => {
    const budget = document.getElementById('budget');
    const cost = document.getElementById('cost');
    const seats = document.getElementById('seats');
    const remaining = document.getElementById('remaining');
    const format = new Intl.NumberFormat('en-KE', { maximumFractionDigits: 2 });

    function updateEstimate() {
        const available = Math.round(budget.valueAsNumber * 100);
        const price = Math.round(cost.valueAsNumber * 100);

        if (!budget.validity.valid || !cost.validity.valid ||
            !Number.isSafeInteger(available) || !Number.isSafeInteger(price) || price <= 0) {
            seats.value = '—';
            remaining.value = '—';
            return;
        }

        seats.value = format.format(Math.floor(available / price));
        remaining.value = 'KES ' + format.format((available % price) / 100);
    }

    budget.addEventListener('input', updateEstimate);
    cost.addEventListener('input', updateEstimate);
    updateEstimate();
})();
