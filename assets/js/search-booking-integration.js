document.addEventListener('DOMContentLoaded', () => {
    const searchForms = [...document.querySelectorAll('[data-booking-form]')];
    if (!searchForms.length) return;

    const modal = document.createElement('div');
    modal.className = 'search-lead-modal';
    modal.innerHTML = `
        <div class="search-lead-dialog" role="dialog" aria-modal="true" aria-labelledby="searchLeadTitle">
            <button type="button" class="search-lead-close" aria-label="Close">×</button>
            <div class="search-lead-heading"><span>✦</span><div><small>Himachal Stay</small><h2 id="searchLeadTitle">Complete your request</h2></div></div>
            <div class="search-selection-summary"></div>
            <form>
                <input type="hidden" name="website" tabindex="-1" autocomplete="off">
                <div class="search-lead-row"><label>Full name *<input name="name" required autocomplete="name"></label><label>Phone number *<input name="phone" required autocomplete="tel"></label></div>
                <label>Email address<input type="email" name="email" autocomplete="email"></label>
                <div class="search-context-fields"></div>
                <label>Special request<textarea name="message" rows="3" placeholder="Pickup city, preferred hotel, children, or anything else…"></textarea></label>
                <label class="search-lead-consent"><input type="checkbox" required><span>I agree to be contacted about this booking request.</span></label>
                <div class="search-lead-status" aria-live="polite"></div>
                <button type="submit">Send booking request <span>→</span></button>
            </form>
        </div>`;
    document.body.appendChild(modal);

    const leadForm = modal.querySelector('form');
    const contextFields = modal.querySelector('.search-context-fields');
    const summary = modal.querySelector('.search-selection-summary');
    const status = modal.querySelector('.search-lead-status');
    let bookingPayload = {};

    const clean = (value) => (value || '').replace(/\s+/g, ' ').trim();
    const label = (form, selector) => clean(form.querySelector(selector)?.textContent);
    const selectedLabels = (form) => [...form.querySelectorAll('[data-booking-label]')].map((node) => clean(node.textContent));
    const countFromText = (text, pattern, fallback = 1) => {
        const found = clean(text).match(pattern);
        return found ? Number(found[1]) : fallback;
    };
    const isoDate = (dayMonth, yearText = '') => {
        const value = clean(dayMonth);
        if (!value) return '';
        const year = (yearText.match(/\b(20\d{2})\b/) || [])[1] || new Date().getFullYear();
        const parsed = new Date(`${value} ${year} 12:00:00`);
        if (Number.isNaN(parsed.getTime())) return '';
        return `${parsed.getFullYear()}-${String(parsed.getMonth() + 1).padStart(2, '0')}-${String(parsed.getDate()).padStart(2, '0')}`;
    };

    const readBooking = (form) => {
        const kind = form.dataset.bookingForm || 'tours';
        const labels = selectedLabels(form);
        const data = { kind, details: {} };

        if (kind === 'tours') {
            data.service = 'Tour booking';
            data.destination = labels[0] === 'Select' ? '' : labels[0];
            data.details.tour_type = labels[1] === 'Select' ? '' : labels[1];
            data.travel_date = form.querySelector('[data-booking-date]')?.value || '';
            data.details.travelers = 1;
        } else if (kind === 'hotels') {
            const guestText = label(form, '[data-guest-summary]');
            const roomText = clean(form.querySelector('[data-guest-room] small')?.textContent);
            const checkInText = label(form, '[data-hotel-checkin-label]');
            const checkOutText = label(form, '[data-hotel-checkout-label]');
            data.service = 'Hotels';
            data.destination = labels[0] === 'Where to?' ? '' : labels[0];
            data.travel_date = isoDate(checkInText);
            data.details.check_in = data.travel_date;
            data.details.check_out = isoDate(checkOutText);
            data.details.guests = countFromText(guestText, /(\d+)\s*Adults?/i);
            data.details.children = countFromText(guestText, /(\d+)\s*Child/i, 0);
            data.details.rooms = countFromText(roomText, /(\d+)\s*Room/i);
        } else if (kind === 'taxi') {
            const dateText = label(form, '[data-taxi-date-label]');
            const yearText = label(form, '[data-taxi-day-label]');
            data.service = 'Taxi';
            data.destination = '';
            data.travel_date = isoDate(dateText, yearText);
            data.details.taxi_type = labels[0] === 'Select' ? '' : labels[0];
        } else {
            const dateText = label(form, '[data-experience-date-label]');
            const yearText = label(form, '[data-experience-day-label]');
            data.service = 'Experience booking';
            data.destination = labels[0] === 'Select' ? '' : labels[0];
            data.travel_date = isoDate(dateText, yearText);
            data.details.activity_category = labels[1] === 'Select' ? '' : labels[1];
            data.details.travelers = 1;
        }
        return data;
    };

    const contextMarkup = (kind) => {
        if (kind === 'taxi') return `<div class="search-lead-row"><label>Pickup location *<input name="pickup" required></label><label>Drop location *<input name="dropoff" required></label></div><label>Passengers *<input type="number" name="passengers" value="2" min="1" required></label>`;
        return `<label>${kind === 'hotels' ? 'Additional guest information' : 'Number of travellers'}<input type="number" name="travelers" value="1" min="1"></label>`;
    };

    const openModal = (form) => {
        bookingPayload = readBooking(form);
        leadForm.reset();
        contextFields.innerHTML = contextMarkup(bookingPayload.kind);
        const chips = [
            bookingPayload.service,
            bookingPayload.destination,
            bookingPayload.travel_date,
            ...Object.values(bookingPayload.details).filter((value) => value !== '' && value !== 0)
        ].filter(Boolean);
        summary.innerHTML = chips.slice(0, 6).map((value) => `<span>${String(value).replace(/[<>&"]/g, '')}</span>`).join('');
        modal.querySelector('h2').textContent = `${bookingPayload.service} request`;
        status.textContent = '';
        status.className = 'search-lead-status';
        modal.classList.add('open');
        document.body.classList.add('search-modal-open');
        setTimeout(() => leadForm.elements.name.focus(), 80);
    };
    const closeModal = () => {
        modal.classList.remove('open');
        document.body.classList.remove('search-modal-open');
    };
    modal.querySelector('.search-lead-close').addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeModal(); });

    searchForms.forEach((form) => {
        const submitButton = form.querySelector(':scope > button:last-of-type');
        submitButton?.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopImmediatePropagation();
            openModal(form);
        }, true);
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            openModal(form);
        });
    });

    leadForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const values = Object.fromEntries(new FormData(leadForm).entries());
        const details = {...bookingPayload.details};
        ['pickup','dropoff','passengers','travelers'].forEach((key) => {
            if (values[key] !== undefined && values[key] !== '') details[key] = values[key];
        });
        if (bookingPayload.kind !== 'taxi' && values.travelers) {
            details.guests = values.travelers;
        }
        const payload = {
            name: values.name,
            email: values.email,
            phone: values.phone,
            website: values.website,
            source: `homepage-${bookingPayload.kind}-search`,
            service: bookingPayload.service,
            destination: bookingPayload.destination,
            travel_date: bookingPayload.travel_date,
            message: values.message,
            details,
            page: location.href
        };
        const button = leadForm.querySelector('[type=submit]');
        button.disabled = true;
        status.textContent = 'Saving your booking request…';
        try {
            const response = await fetch('api/lead.php', {
                method: 'POST',
                headers: {'Content-Type':'application/json','Accept':'application/json'},
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (!response.ok || !result.ok) throw new Error(result.message || 'Unable to save this request.');
            status.textContent = `${result.message} Reference: #${result.lead_id}`;
            status.className = 'search-lead-status success';
            button.innerHTML = 'Request saved ✓';
        } catch (error) {
            status.textContent = error.message || 'Unable to submit. Please call or WhatsApp us.';
            status.className = 'search-lead-status error';
        } finally {
            button.disabled = false;
        }
    });
});
