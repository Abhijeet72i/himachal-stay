document.addEventListener('click', event => {
    const form = event.target.closest('[data-booking-form="hotels"]');
    const button = event.target.closest('button');
    if (!form || !button || button.closest('[data-hotel-calendar]')) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    const destination = form.querySelector('[data-booking-selected]')?.textContent?.trim() || '';
    const checkIn = form.querySelector('[data-live-primary-date]')?.value || '';
    const checkOut = form.querySelector('[data-live-secondary-date]')?.value || '';
    const url = new URL('/hotel/', location.origin);
    if (destination && destination.toLowerCase() !== 'where to?') url.searchParams.set('destination',destination);
    if (checkIn) url.searchParams.set('check_in',checkIn);
    if (checkOut) url.searchParams.set('check_out',checkOut);
    location.href = url;
}, true);

