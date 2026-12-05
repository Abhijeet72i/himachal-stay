document.addEventListener('click', event => {
    const form = event.target.closest('[data-booking-form="hotels"]');
    const button = event.target.closest('button');
    if (!form || !button || button !== form.querySelector(':scope > button:last-of-type')) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    const destination = form.querySelector('[data-booking-label]')?.textContent?.trim() || '';
    const url = new URL('/hotel/', location.origin);
    if (destination && destination.toLowerCase() !== 'where to?') url.searchParams.set('destination', destination);
    location.href = url;
}, true);
