(function () {
    const previousFetch = window.fetch.bind(window);
    window.fetch = async function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';
        if (url.includes('api/lead.php') && typeof options.body === 'string') {
            try {
                const payload = JSON.parse(options.body);
                if (String(payload.source || '').startsWith('homepage-')) {
                    const form = document.querySelector(`[data-booking-form="${String(payload.source).replace('homepage-','').replace('-search','')}"]`);
                    if (form) {
                        const primary = form.querySelector('[data-live-primary-date]');
                        const secondary = form.querySelector('[data-live-secondary-date]');
                        if (primary?.value) payload.travel_date = primary.value;
                        payload.details = payload.details || {};
                        if (form.dataset.bookingForm === 'hotels') {
                            payload.details.check_in = primary?.value || '';
                            payload.details.check_out = secondary?.value || '';
                        }
                        options = {...options, body:JSON.stringify(payload)};
                    }
                }
            } catch {}
        }
        return previousFetch(resource, options);
    };
})();

document.addEventListener('DOMContentLoaded', () => {
    const shell = document.querySelector('.booking-shell');
    if (!shell) return;
    shell.classList.add('live-calendars-ready');
    const today = startOfDay(new Date());
    const tomorrow = addDays(today, 1);
    const maxDate = addDays(today, 730);

    setupExistingDate(
        document.querySelector('[data-booking-date]'),
        tomorrow,
        document.querySelector('[data-booking-date-label]'),
        document.querySelector('[data-booking-day-label]'),
        'Tour travel date'
    );
    setupInjectedDate(
        document.querySelector('[data-taxi-date-open]'),
        tomorrow,
        document.querySelector('[data-taxi-date-label]'),
        document.querySelector('[data-taxi-day-label]'),
        'Taxi travel date'
    );
    setupInjectedDate(
        document.querySelector('[data-experience-date-open]'),
        tomorrow,
        document.querySelector('[data-experience-date-label]'),
        document.querySelector('[data-experience-day-label]'),
        'Experience date'
    );

    const hotelFields = [...document.querySelectorAll('[data-hotel-date-open]')];
    if (hotelFields.length >= 2) {
        const checkin = createInput(hotelFields[0], 'Hotel check-in date', addDays(today, 1), 'check_in');
        const checkout = createInput(hotelFields[1], 'Hotel check-out date', addDays(today, 3), 'check_out');
        checkin.dataset.livePrimaryDate = 'true';
        checkout.dataset.liveSecondaryDate = 'true';
        const checkinLabel = document.querySelector('[data-hotel-checkin-label]');
        const checkoutLabel = document.querySelector('[data-hotel-checkout-label]');
        const updateHotelLabels = () => {
            const start = parseISO(checkin.value);
            const end = parseISO(checkout.value);
            if (checkinLabel) checkinLabel.textContent = formatShort(start);
            if (checkoutLabel) checkoutLabel.textContent = formatShort(end);
            checkout.min = iso(addDays(start, 1));
            if (end <= start) checkout.value = iso(addDays(start, 1));
        };
        checkin.addEventListener('change', updateHotelLabels);
        checkout.addEventListener('change', updateHotelLabels);
        updateHotelLabels();
    }

    function setupExistingDate(input, initial, label, dayLabel, aria) {
        if (!input) return;
        input.classList.add('live-date-input');
        input.dataset.livePrimaryDate = 'true';
        input.min = iso(today);
        input.max = iso(maxDate);
        input.value = input.value && parseISO(input.value) >= today ? input.value : iso(initial);
        input.setAttribute('aria-label', aria);
        input.addEventListener('click', event => event.stopPropagation());
        const update = () => updateLabels(parseISO(input.value), label, dayLabel);
        input.addEventListener('change', update);
        update();
    }

    function setupInjectedDate(field, initial, label, dayLabel, aria) {
        if (!field) return;
        const input = createInput(field, aria, initial, 'travel_date');
        input.dataset.livePrimaryDate = 'true';
        input.addEventListener('change', () => updateLabels(parseISO(input.value), label, dayLabel));
        updateLabels(parseISO(input.value), label, dayLabel);
    }

    function createInput(field, aria, initial, name) {
        let input = field.querySelector(':scope > input.live-date-input');
        if (!input) {
            input = document.createElement('input');
            input.type = 'date';
            input.className = 'live-date-input';
            input.name = name;
            field.append(input);
        }
        input.min = iso(today);
        input.max = iso(maxDate);
        input.value = iso(initial);
        input.setAttribute('aria-label', aria);
        input.addEventListener('click', event => event.stopPropagation());
        return input;
    }

    function updateLabels(date, label, dayLabel) {
        if (label) label.textContent = formatShort(date);
        if (dayLabel) dayLabel.textContent = `${date.toLocaleDateString('en-GB',{weekday:'long'})} ${date.getFullYear()}`;
    }
    function startOfDay(date) {
        return new Date(date.getFullYear(), date.getMonth(), date.getDate());
    }
    function addDays(date, days) {
        const next = new Date(date);
        next.setDate(next.getDate() + days);
        return next;
    }
    function iso(date) {
        return `${date.getFullYear()}-${String(date.getMonth()+1).padStart(2,'0')}-${String(date.getDate()).padStart(2,'0')}`;
    }
    function parseISO(value) {
        const parsed = new Date(`${value}T00:00:00`);
        return Number.isNaN(parsed.getTime()) ? tomorrow : parsed;
    }
    function formatShort(date) {
        return date.toLocaleDateString('en-GB',{day:'numeric',month:'long'});
    }
});
