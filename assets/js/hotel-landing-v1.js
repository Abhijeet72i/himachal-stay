document.addEventListener('DOMContentLoaded', () => {
    const search = document.querySelector('[data-hotel-search]');
    const cards = [...document.querySelectorAll('.hotel-card')];
    const empty = document.querySelector('[data-hotel-empty]');
    const modal = document.querySelector('[data-hotel-modal]');
    const form = document.querySelector('[data-hotel-booking-form]');
    const status = document.querySelector('[data-hotel-status]');
    if (!search || !modal || !form) return;

    const params = new URLSearchParams(location.search);
    ['destination','check_in','check_out','guests'].forEach(name => {
        const value = params.get(name);
        if (value && search.elements[name]) search.elements[name].value = value;
    });

    function filterHotels() {
        const destination = search.elements.destination.value;
        let count = 0;
        cards.forEach(card => {
            const visible = !destination || card.dataset.destination === destination;
            card.hidden = !visible;
            if (visible) count++;
        });
        empty.style.display = count ? 'none' : 'block';
        document.querySelector('#hotelRooms')?.scrollIntoView({behavior:'smooth'});
    }

    search.addEventListener('submit', event => {
        event.preventDefault();
        filterHotels();
        const url = new URL(location.href);
        new FormData(search).forEach((value,key) => value && url.searchParams.set(key,value));
        history.replaceState({},'',url);
    });

    function openBooking(button) {
        const hotel = button.dataset.hotel;
        form.reset();
        form.elements.hotel.value = hotel;
        form.elements.nightly_rate.value = button.dataset.rate;
        form.elements.destination.value = button.dataset.destination;
        ['check_in','check_out','guests'].forEach(name => {
            if (search.elements[name]?.value) form.elements[name].value = search.elements[name].value;
        });
        document.querySelector('[data-hotel-modal-title]').textContent = hotel;
        document.querySelector('[data-hotel-summary]').textContent = `${button.dataset.destination} · From ₹${Number(button.dataset.rate).toLocaleString('en-IN')} per room/night`;
        status.textContent = '';
        modal.classList.add('open');
        modal.setAttribute('aria-hidden','false');
        document.body.style.overflow = 'hidden';
        form.elements.name.focus();
    }

    document.querySelectorAll('[data-hotel-book]').forEach(button => button.addEventListener('click', () => openBooking(button)));
    function closeModal() { modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); document.body.style.overflow=''; }
    document.querySelector('[data-hotel-close]')?.addEventListener('click', closeModal);
    modal.addEventListener('click', event => { if (event.target === modal) closeModal(); });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const payload = Object.fromEntries(new FormData(form));
        status.className = 'hotel-status';
        status.textContent = 'Sending your booking request…';
        try {
            const response = await fetch('/api/hotel-booking-v1.php', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});
            const result = await response.json();
            if (!response.ok || !result.ok) throw new Error(result.message || 'Unable to send the booking.');
            status.classList.add('success');
            status.textContent = `Request received. Your reference is ${result.reference}.`;
            form.querySelector('button[type="submit"]').disabled = true;
        } catch (error) {
            status.classList.add('error');
            status.textContent = error.message;
        }
    });
});

