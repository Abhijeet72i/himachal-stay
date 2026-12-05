document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-hotel-search-v2]');
    const cards = [...document.querySelectorAll('.hotel-card')];
    if (!form || !cards.length) return;
    const params = new URLSearchParams(location.search);
    const destination = (params.get('destination') || '').trim();
    const checkIn = params.get('check_in') || '';
    const checkOut = params.get('check_out') || '';
    const guests = params.get('guests') || '';
    if (destination) form.elements.destination.value = destination;
    if (checkIn) form.elements.check_in.value = checkIn;
    if (checkOut) form.elements.check_out.value = checkOut;
    if (guests) form.elements.guests.value = guests;
    let visible = 0;
    cards.forEach(card => {
        const cardDestination = card.querySelector('[data-hotel-book]')?.dataset.destination || '';
        const show = !destination || cardDestination.toLowerCase() === destination.toLowerCase();
        card.hidden = !show;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
        card.querySelectorAll('a[href^="/hotel/"]').forEach(link => {
            const url = new URL(link.href);
            if (checkIn) url.searchParams.set('check_in', checkIn);
            if (checkOut) url.searchParams.set('check_out', checkOut);
            if (guests) url.searchParams.set('guests', guests);
            link.href = url;
        });
    });
    const heading = document.querySelector('.hotel-results .hotel-heading h2');
    const kicker = document.querySelector('.hotel-results .hotel-kicker');
    const count = document.querySelector('.hotel-result-count');
    if (destination && heading) heading.textContent = `Hotels in ${destination}`;
    if (destination && kicker) kicker.textContent = 'SEARCH RESULTS';
    if (count) count.textContent = `${visible} stay${visible === 1 ? '' : 's'} found${checkIn && checkOut ? ' for your selected dates' : ''}.`;
    if (!visible) {
        const empty = document.createElement('div');
        empty.className = 'hotel-empty hotel-empty-visible';
        empty.innerHTML = '<h3>No listed stay matched this destination.</h3><p>Try All Himachal or WhatsApp us for a hand-picked partner property.</p><a href="https://wa.me/919816075319">Ask on WhatsApp</a>';
        document.querySelector('.hotel-results')?.append(empty);
    }
});
