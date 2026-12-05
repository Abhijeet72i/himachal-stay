document.addEventListener('DOMContentLoaded', () => {
    const prices = {
        'manali tour package': 'Starting from ₹8,999 per person.',
        'manali sightseeing': 'Vehicle package starts from ₹12,000.',
        'dharamshala tour package': 'Starting from ₹14,999 per person.',
        'dharamshala mcleodganj tour packages': 'Starting from ₹9,999 per person.',
        'kinnaur tour package': 'Starting from ₹18,499 per person.',
        'spiti group tour package': 'Starting from ₹24,999 per person.',
        'spiti family tour package': 'Starting from ₹28,999 per person.'
    };

    const enhance = () => {
        document.querySelectorAll('.related-package-details > div').forEach((item) => {
            item.tabIndex = 0;
            item.setAttribute('role', 'button');
            item.setAttribute('aria-label', item.querySelector('strong')?.textContent.trim() || 'Package detail');
        });

        document.querySelectorAll('.exact-package').forEach((card) => {
            const title = card.querySelector('h3')?.textContent.trim().toLowerCase();
            const note = title ? prices[title] : '';
            const inclusion = card.querySelector('.related-package-details > div:last-child p');
            if (note && inclusion && !inclusion.dataset.priced) {
                inclusion.textContent = `${note} ${inclusion.textContent}`;
                inclusion.dataset.priced = '1';
            }
        });
    };

    enhance();
    new MutationObserver(enhance).observe(document.body, {childList: true, subtree: true});
});
