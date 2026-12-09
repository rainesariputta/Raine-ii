const zipper = document.querySelector('.zipper');
const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function remember(on) {
    try {
        on ? sessionStorage.setItem('zip', '1') : sessionStorage.removeItem('zip');
    } catch (e) {}
}

// New page: unzip if we arrived through a zipped link.
function unzip() {
    remember(false);
    if (!document.documentElement.classList.contains('zipped') && !zipper.classList.contains('is-closed')) return;

    zipper.classList.add('is-closed');
    document.documentElement.classList.remove('zipped');

    requestAnimationFrame(() => requestAnimationFrame(() => {
        zipper.classList.add('is-opening');
        zipper.classList.remove('is-closed');
        setTimeout(() => zipper.classList.remove('is-opening'), 1100);
    }));
}

unzip();

// Back button can restore a page that is still zipped.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) unzip();
});

// Close the zipper, then go to the next page.
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');

    if (!link || reduced || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey) return;
    if (link.origin !== location.origin || link.target === '_blank' || link.hasAttribute('download') || link.pathname === location.pathname) return;

    event.preventDefault();
    remember(true);
    zipper.classList.add('is-closed');
    setTimeout(() => { location.href = link.href; }, 650);
});

// Demo card picture follows what is typed.
const cardInput = document.querySelector('input[name="card_number"]');
const cardPreview = document.querySelector('[data-card-preview]');

if (cardInput && cardPreview) {
    cardInput.addEventListener('input', () => {
        const digits = cardInput.value.replace(/\D/g, '').slice(0, 16);
        cardPreview.textContent = digits.padEnd(16, '•').match(/.{4}/g).join(' ');
    });
}
