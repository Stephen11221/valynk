const homeSheet = document.querySelector('.home-sheet');
const homeHeader = document.querySelector('.valynk-nav');
const oneScreenHomepage = window.matchMedia('(min-width: 1200px) and (min-height: 700px)');
const minimumHomeScale = .72;
let homeFitFrame;

function fitHomeSheet() {
    homeSheet.style.removeProperty('--home-fit');
    if (!oneScreenHomepage.matches) return;

    const availableHeight = window.innerHeight - homeHeader.getBoundingClientRect().height;
    const fits = () => homeSheet.getBoundingClientRect().height <= availableHeight;
    if (fits()) return;

    homeSheet.style.setProperty('--home-fit', minimumHomeScale);
    if (!fits()) return;

    let low = minimumHomeScale;
    let high = 1;
    while (high - low > .005) {
        const scale = (low + high) / 2;
        homeSheet.style.setProperty('--home-fit', scale);
        if (fits()) low = scale;
        else high = scale;
    }
    homeSheet.style.setProperty('--home-fit', low);
}

function queueHomeFit() {
    cancelAnimationFrame(homeFitFrame);
    homeFitFrame = requestAnimationFrame(fitHomeSheet);
}

window.addEventListener('resize', queueHomeFit);
window.addEventListener('load', queueHomeFit, {once: true});
document.fonts.ready.then(queueHomeFit);
queueHomeFit();
