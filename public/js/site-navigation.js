const siteSearch = document.querySelector('.site-search');
const siteSearchInput = siteSearch?.querySelector('input');
const siteSearchResults = siteSearch?.querySelectorAll('li');
const siteSearchEmpty = siteSearch?.querySelector('.site-search-empty');

siteSearchInput?.addEventListener('input', () => {
    const query = siteSearchInput.value.trim().toLowerCase();
    let hasResults = false;

    for (const result of siteSearchResults) {
        result.hidden = !result.textContent.toLowerCase().includes(query);
        hasResults ||= !result.hidden;
    }

    siteSearchEmpty.hidden = hasResults;
});

siteSearch?.addEventListener('toggle', () => {
    if (siteSearch.open) {
        siteSearchInput.focus();
    }
});

siteSearch?.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        siteSearch.open = false;
        siteSearch.querySelector('summary').focus();
    }
});
