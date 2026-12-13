const siteNavigation = document.querySelector('.valynk-nav');
const siteNavigationToggle = siteNavigation.querySelector('#nav-toggle');
const siteSearch = siteNavigation.querySelector('.valynk-site-search');
const siteSearchInput = siteSearch.querySelector('input');
const siteSearchResults = siteSearch.querySelectorAll('li');
const siteSearchEmpty = siteSearch.querySelector('.site-search-empty');
const sitePanels = [...siteNavigation.querySelectorAll('details')];

const setSiteMenuOpen = (open) => {
    siteNavigationToggle.setAttribute('aria-expanded', String(open));
    siteNavigationToggle.setAttribute('aria-label', open ? 'Close website menu' : 'Open website menu');
    if (open) {
        sitePanels.forEach((panel) => { panel.open = false; });
        siteNavigation.querySelector('#primary-links a').focus();
    }
};

siteNavigationToggle.addEventListener('click', () => {
    setSiteMenuOpen(siteNavigationToggle.getAttribute('aria-expanded') !== 'true');
});

siteSearchInput.addEventListener('input', () => {
    const query = siteSearchInput.value.trim().toLowerCase();
    let hasResults = false;
    for (const result of siteSearchResults) {
        result.hidden = !result.textContent.toLowerCase().includes(query);
        hasResults ||= !result.hidden;
    }
    siteSearchEmpty.hidden = hasResults;
});

for (const panel of sitePanels) {
    panel.addEventListener('toggle', () => {
        if (!panel.open) return;
        setSiteMenuOpen(false);
        sitePanels.filter((other) => other !== panel).forEach((other) => { other.open = false; });
        if (panel === siteSearch) siteSearchInput.focus();
    });
}

document.addEventListener('click', (event) => {
    if (!siteNavigation.contains(event.target)) {
        setSiteMenuOpen(false);
        sitePanels.forEach((panel) => { panel.open = false; });
    }
});

siteNavigation.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const panel = sitePanels.find((item) => item.open);
    if (panel) {
        panel.open = false;
        panel.querySelector('summary').focus();
    } else if (siteNavigationToggle.getAttribute('aria-expanded') === 'true') {
        setSiteMenuOpen(false);
        siteNavigationToggle.focus();
    }
});

window.matchMedia('(max-width: 1120px)').addEventListener('change', () => setSiteMenuOpen(false));
