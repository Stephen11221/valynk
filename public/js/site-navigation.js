const siteSearch = document.querySelector('.site-search');
const siteNavigationToggle = document.querySelector('#nav-toggle');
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

document.querySelectorAll('.site-header a[href^="#"]').forEach((link) => {
    link.addEventListener('click', () => {
        if (siteNavigationToggle) {
            siteNavigationToggle.checked = false;
        }

        if (siteSearch) {
            siteSearch.open = false;
        }
    });
});

const developmentIntro = document.querySelector('#development-intro');
document.querySelector('[data-development-intro]')?.addEventListener('click', (event) => {
    if (!developmentIntro?.showModal || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
        return;
    }

    event.preventDefault();
    developmentIntro.showModal();
});
