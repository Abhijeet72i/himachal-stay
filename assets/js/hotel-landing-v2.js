document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('[data-hotel-modal]');
    const form = document.querySelector('[data-hotel-booking-form]');
    const status = document.querySelector('[data-hotel-status]');
    if (!modal || !form || !status) return;
    const params = new URLSearchParams(location.search);
    const search = document.querySelector('[data-hotel-search-v2]');

    search?.addEventListener('submit', event => {
        const start = search.elements.check_in.value;
        const end = search.elements.check_out.value;
        if (start && end && end <= start) {
            event.preventDefault();
            search.elements.check_out.setCustomValidity('Check-out must be after check-in.');
            search.elements.check_out.reportValidity();
        } else {
            search.elements.check_out.setCustomValidity('');
        }
    });

    function openBooking(button) {
        form.reset();
        form.elements.hotel.value = button.dataset.hotel || '';
        form.elements.nightly_rate.value = button.dataset.rate || '';
        form.elements.destination.value = button.dataset.destination || '';
        ['check_in','check_out','guests'].forEach(name => {
            const value = search?.elements[name]?.value || params.get(name);
            if (value && form.elements[name]) form.elements[name].value = value;
        });
        document.querySelector('[data-hotel-modal-title]').textContent = button.dataset.hotel;
        document.querySelector('[data-hotel-summary]').textContent = `${button.dataset.destination} · Starting from ₹${Number(button.dataset.rate).toLocaleString('en-IN')} per room/night`;
        status.className = 'hotel-status';
        status.textContent = '';
        form.querySelector('button[type="submit"]').disabled = false;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden','false');
        document.body.style.overflow = 'hidden';
    }
    document.querySelectorAll('[data-hotel-book]').forEach(button => button.addEventListener('click', () => openBooking(button)));
    const close = () => { modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); document.body.style.overflow=''; };
    document.querySelector('[data-hotel-close]')?.addEventListener('click', close);
    modal.addEventListener('click', event => { if (event.target === modal) close(); });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const payload = Object.fromEntries(new FormData(form));
        if (payload.check_out <= payload.check_in) {
            status.className='hotel-status error';
            status.textContent='Check-out must be after check-in.';
            return;
        }
        const submit = form.querySelector('button[type="submit"]');
        submit.disabled = true;
        status.className='hotel-status';
        status.textContent='Sending your booking request…';
        try {
            const response = await fetch('/api/hotel-booking-v1.php',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(payload)});
            const result = await response.json();
            if (!response.ok || !result.ok) throw new Error(result.message || 'Unable to send the booking.');
            status.className='hotel-status success';
            status.textContent=`Request received. Reference: ${result.reference}. Estimated total: ₹${Number(result.amount).toLocaleString('en-IN')}.`;
        } catch (error) {
            status.className='hotel-status error';
            status.textContent=error.message;
            submit.disabled=false;
        }
    });
});
