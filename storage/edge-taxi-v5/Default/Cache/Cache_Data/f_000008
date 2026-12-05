document.addEventListener('DOMContentLoaded', () => {
    const url = new URL(location.href);
    const category = url.searchParams.get('cat') || '';
    const tour = url.searchParams.get('tour') || '';
    const isHome = Boolean(document.querySelector('[data-booking-form="taxi"]'));
    const isTaxiPage = (location.pathname.endsWith('/tour-category.php') && category.startsWith('taxi')) ||
        (location.pathname.endsWith('/tour-details.php') && tour.startsWith('taxi'));
    if (!isHome && !isTaxiPage) return;

    const locations = [
        'Shimla','Kufri','Naldehra','Mashobra','Chail','Narkanda',
        'Manali','Solang Valley','Kasol','Manikaran','Kullu','Sissu',
        'Dharamshala','McLeod Ganj','Dalhousie','Khajjiar',
        'Kinnaur','Sangla','Chitkul','Kalpa','Reckong Peo',
        'Spiti Valley','Kaza','Tabo','Nako','Chandratal',
        'Chandigarh','Chandigarh Airport','Kalka Railway Station',
        'Delhi','Delhi Airport','Amritsar','Amritsar Airport'
    ];
    const coordinates = {
        Shimla:[31.1048,77.1734],Kufri:[31.0982,77.2674],Naldehra:[31.2064,77.1856],
        Mashobra:[31.1300,77.2280],Chail:[30.9676,77.1899],Narkanda:[31.2570,77.4615],
        Manali:[32.2432,77.1892],'Solang Valley':[32.3150,77.1570],Kasol:[32.0090,77.3150],
        Manikaran:[32.0275,77.3483],Kullu:[31.9579,77.1095],Sissu:[32.4830,77.1246],
        Dharamshala:[32.2190,76.3234],'McLeod Ganj':[32.2426,76.3213],Dalhousie:[32.5387,75.9710],
        Khajjiar:[32.5479,76.0590],Kinnaur:[31.6050,78.4752],Sangla:[31.4250,78.2670],
        Chitkul:[31.3518,78.4365],Kalpa:[31.5374,78.2513],'Reckong Peo':[31.5390,78.2750],
        'Spiti Valley':[32.2461,78.0349],Kaza:[32.2253,78.0716],Tabo:[32.0939,78.3836],
        Nako:[31.8817,78.6273],Chandratal:[32.4753,77.6150],Chandigarh:[30.7333,76.7794],
        'Chandigarh Airport':[30.6735,76.7885],'Kalka Railway Station':[30.8395,76.9408],
        Delhi:[28.6139,77.2090],'Delhi Airport':[28.5562,77.1000],Amritsar:[31.6340,74.8723],
        'Amritsar Airport':[31.7096,74.7973]
    };
    const vehicles = {
        Sedan:{price:2000,perKm:14,seats:'4 seats',bags:'2 bags',icon:'fa-car-side'},
        Ertiga:{price:3000,perKm:18,seats:'6 seats',bags:'3 bags',icon:'fa-car'},
        'Innova Crysta':{price:5000,perKm:22,seats:'7 seats',bags:'4 bags',icon:'fa-car-rear'},
        'Tempo Traveller':{price:5500,perKm:28,seats:'12 seats',bags:'8 bags',icon:'fa-van-shuttle'},
        '4x4 SUV':{price:7500,perKm:35,seats:'5 seats',bags:'4 bags',icon:'fa-truck-pickup'}
    };
    const modes = [
        ['local','Local Rental'],['oneway','One Way'],['round','Round Trip'],
        ['road','Road Trip'],['transfer','Local Transfer']
    ];

    let host;
    const homeForm = document.querySelector('[data-booking-form="taxi"]');
    if (homeForm) {
        homeForm.innerHTML = '';
        homeForm.classList.add('hs-taxi-app','hs-taxi-home');
        host = homeForm;
    } else {
        const section = document.createElement('section');
        section.className = 'hs-taxi-section';
        section.innerHTML = '<div class="container"><div class="hs-taxi-heading"><span>Himachal Stay Taxi</span><h2>Book your Himachal taxi</h2><p>Choose your route, date and cab. Your request goes directly to our booking desk.</p></div><div class="hs-taxi-app"></div></div>';
        const anchor = document.querySelector('.tour-list-section,.package-section,.tour-detail-wrap,main');
        anchor?.parentNode?.insertBefore(section, anchor);
        host = section.querySelector('.hs-taxi-app');
    }
    if (!host) return;

    host.innerHTML = `
        <div class="hs-taxi-modes" role="tablist">
            ${modes.map(([key,label],index)=>`<button type="button" data-taxi-mode="${key}" class="${index===0?'active':''}" role="tab"><i></i>${label}</button>`).join('')}
        </div>
        <div class="hs-taxi-fields"></div>
        <button type="button" class="hs-taxi-search"><i class="fa-solid fa-magnifying-glass"></i> Search available cabs</button>
        <p class="hs-taxi-error" aria-live="polite"></p>
        <div class="hs-taxi-results" aria-live="polite"></div>`;

    let activeMode = 'local';
    let lastSearch = null;
    const fields = host.querySelector('.hs-taxi-fields');
    const error = host.querySelector('.hs-taxi-error');
    const results = host.querySelector('.hs-taxi-results');
    const today = localDateTime(new Date(Date.now() + 60 * 60 * 1000));

    host.querySelectorAll('[data-taxi-mode]').forEach(button => button.addEventListener('click', () => {
        activeMode = button.dataset.taxiMode;
        host.querySelectorAll('[data-taxi-mode]').forEach(item => item.classList.toggle('active', item === button));
        renderFields();
        results.innerHTML = '';
        error.textContent = '';
    }));
    host.querySelector('.hs-taxi-search').addEventListener('click', searchCabs);
    renderFields();

    function locationOptions(selected = '') {
        return `<option value="">Select location</option>${locations.map(place=>`<option ${place===selected?'selected':''}>${place}</option>`).join('')}`;
    }
    function vehicleOptions() {
        return `<option value="">All taxi types</option>${Object.keys(vehicles).map(name=>`<option>${name}</option>`).join('')}`;
    }
    function field(label, control, icon) {
        return `<label><span>${label}</span><div><i class="fa-solid ${icon}"></i>${control}</div></label>`;
    }
    function renderFields() {
        const source = field('Source location', `<select name="source">${locationOptions('Shimla')}</select>`, 'fa-location-dot');
        const pickup = field('Pickup date & time', `<input name="pickup" type="datetime-local" min="${today}" value="${today}">`, 'fa-calendar-days');
        const taxi = field('Taxi type', `<select name="vehicle">${vehicleOptions()}</select>`, 'fa-taxi');
        if (activeMode === 'local') {
            fields.innerHTML = source +
                field('Rental package', '<select name="package"><option value="">Select package</option><option value="1">8 hours / 80 km</option><option value="2">12 hours / 120 km</option><option value="3">Full day sightseeing</option></select>', 'fa-route') +
                pickup + taxi;
        } else if (activeMode === 'oneway') {
            fields.innerHTML = source +
                field('Destination', `<select name="destination">${locationOptions()}</select>`, 'fa-location-arrow') +
                pickup + taxi;
        } else if (activeMode === 'round') {
            const returnDate = localDateTime(new Date(Date.now() + 3 * 86400000));
            fields.innerHTML = source +
                field('Destination', `<select name="destination">${locationOptions()}</select>`, 'fa-location-arrow') +
                pickup +
                field('Return date & time', `<input name="return" type="datetime-local" min="${today}" value="${returnDate}">`, 'fa-calendar-check') +
                taxi;
        } else if (activeMode === 'road') {
            fields.innerHTML = source +
                field('Number of days', '<input name="days" type="number" min="1" max="30" value="3">', 'fa-calendar-day') +
                pickup + taxi;
        } else {
            fields.innerHTML = source +
                field('Transfer type', '<select name="transfer"><option value="">Select transfer</option><option>From airport</option><option>To airport</option><option>Railway station</option><option>Hotel transfer</option><option>Bus stand transfer</option></select>', 'fa-plane-arrival') +
                field('Drop location', `<select name="destination">${locationOptions()}</select>`, 'fa-location-arrow') +
                pickup + taxi;
        }
        const pickupInput = fields.querySelector('[name="pickup"]');
        const returnInput = fields.querySelector('[name="return"]');
        pickupInput?.addEventListener('change', () => {
            if (returnInput) {
                returnInput.min = pickupInput.value;
                if (returnInput.value <= pickupInput.value) {
                    const next = new Date(pickupInput.value);
                    next.setDate(next.getDate() + 1);
                    returnInput.value = localDateTime(next);
                }
            }
        });
    }

    function searchCabs() {
        error.textContent = '';
        const data = Object.fromEntries(new FormDataLike(fields));
        const required = ['source','pickup'];
        if (activeMode === 'local') required.push('package');
        if (['oneway','round','transfer'].includes(activeMode)) required.push('destination');
        if (activeMode === 'transfer') required.push('transfer');
        if (activeMode === 'road') required.push('days');
        const missing = required.find(key => !data[key]);
        if (missing) {
            error.textContent = `Please select ${missing.replace('pickup','pickup date').replace('source','source location')}.`;
            fields.querySelector(`[name="${missing}"]`)?.focus();
            return;
        }
        if (data.destination && data.destination === data.source) {
            error.textContent = 'Source and destination must be different.';
            return;
        }
        if (activeMode === 'round' && (!data.return || data.return <= data.pickup)) {
            error.textContent = 'Return date must be after the pickup date.';
            return;
        }
        const selected = data.vehicle ? {[data.vehicle]:vehicles[data.vehicle]} : vehicles;
        lastSearch = data;
        results.innerHTML = `
            <div class="hs-taxi-results-head"><div><span>${modeLabel(activeMode)}</span><h3>Available cabs</h3></div><p>${routeLabel(data)}</p></div>
            <div class="hs-cab-grid">${Object.entries(selected).map(([name,cab])=>cabCard(name,cab,data)).join('')}</div>
            <small class="hs-taxi-disclaimer">Estimated starting fares include the selected route or rental period. Tolls, parking, permits, interstate taxes and seasonal surcharges are confirmed before payment.</small>`;
        results.scrollIntoView({behavior:'smooth',block:'nearest'});
        results.querySelectorAll('[data-book-cab]').forEach(button => button.addEventListener('click', () => openBooking(button.dataset.bookCab, Number(button.dataset.price))));
    }

    function cabCard(name, cab, data) {
        const amount = estimate(name, cab, data);
        return `<article class="hs-cab-card">
            <div class="hs-cab-icon"><i class="fa-solid ${cab.icon}"></i></div>
            <div class="hs-cab-copy"><span>${modeLabel(activeMode)}</span><h4>${name}</h4><p><i class="fa-solid fa-user-group"></i> ${cab.seats} <i class="fa-solid fa-suitcase-rolling"></i> ${cab.bags}</p><small>AC vehicle · Verified driver · 24/7 support</small></div>
            <div class="hs-cab-price"><small>Estimated fare</small><strong>₹${amount.toLocaleString('en-IN')}</strong><button type="button" data-book-cab="${name}" data-price="${amount}">Book this cab</button></div>
        </article>`;
    }
    function estimate(name, cab, data) {
        if (activeMode === 'local') return Math.round(cab.price * Number(data.package || 1));
        if (activeMode === 'road') return cab.price * Math.max(1, Number(data.days || 1));
        if (activeMode === 'transfer') {
            const km = routeDistance(data.source, data.destination);
            return Math.max(Math.round(cab.price * .45), Math.round(km * cab.perKm));
        }
        const km = routeDistance(data.source, data.destination);
        if (activeMode === 'oneway') return Math.max(cab.price, Math.round(km * cab.perKm));
        const days = Math.max(1, Math.ceil((new Date(data.return) - new Date(data.pickup)) / 86400000));
        return Math.max(cab.price * days, Math.round(km * 2 * cab.perKm));
    }
    function routeDistance(from, to) {
        const a = coordinates[from], b = coordinates[to];
        if (!a || !b) return 120;
        const rad = value => value * Math.PI / 180;
        const dLat = rad(b[0]-a[0]), dLon = rad(b[1]-a[1]);
        const h = Math.sin(dLat/2)**2 + Math.cos(rad(a[0]))*Math.cos(rad(b[0]))*Math.sin(dLon/2)**2;
        return Math.max(10, Math.round(6371 * 2 * Math.atan2(Math.sqrt(h),Math.sqrt(1-h)) * 1.38));
    }

    function openBooking(vehicle, price) {
        const data = lastSearch;
        let modal = document.querySelector('.hs-taxi-modal');
        if (!modal) {
            modal = document.createElement('div');
            modal.className = 'hs-taxi-modal';
            modal.innerHTML = `<section><button type="button" class="hs-taxi-close" aria-label="Close">×</button><span class="hs-taxi-modal-icon"><i class="fa-solid fa-taxi"></i></span><h2>Book your taxi</h2><p class="hs-taxi-booking-summary"></p>
                <form><div><label>Your name<input name="name" required></label><label>Phone / WhatsApp<input name="phone" type="tel" required></label></div><label>Email<input name="email" type="email"></label><label>Pickup address or special request<textarea name="message" rows="3"></textarea></label><label class="hs-taxi-consent"><input type="checkbox" required> <span>I agree to be contacted about this taxi booking.</span></label><button type="submit">Send booking request</button><p class="hs-taxi-submit-status" aria-live="polite"></p></form></section>`;
            document.body.append(modal);
            modal.querySelector('.hs-taxi-close').addEventListener('click', closeModal);
            modal.addEventListener('click', event => { if (event.target === modal) closeModal(); });
        }
        modal.dataset.vehicle = vehicle;
        modal.dataset.price = String(price);
        modal.querySelector('.hs-taxi-booking-summary').textContent = `${vehicle} · ${modeLabel(activeMode)} · ${routeLabel(data)} · estimated ₹${price.toLocaleString('en-IN')}`;
        const form = modal.querySelector('form');
        form.reset();
        form.onsubmit = submitBooking;
        modal.classList.add('open');
        document.body.classList.add('hs-taxi-modal-open');
        form.elements.name.focus();
    }
    function closeModal() {
        document.querySelector('.hs-taxi-modal')?.classList.remove('open');
        document.body.classList.remove('hs-taxi-modal-open');
    }
    async function submitBooking(event) {
        event.preventDefault();
        const form = event.currentTarget;
        const status = form.querySelector('.hs-taxi-submit-status');
        const button = form.querySelector('[type="submit"]');
        const customer = Object.fromEntries(new FormData(form).entries());
        const modal = form.closest('.hs-taxi-modal');
        const price = Number(modal.dataset.price);
        const vehicle = modal.dataset.vehicle;
        const data = lastSearch;
        status.textContent = 'Sending your booking request…';
        button.disabled = true;
        try {
            const response = await fetch('/api/lead.php', {
                method:'POST',
                headers:{'Content-Type':'application/json','Accept':'application/json'},
                body:JSON.stringify({
                    name:customer.name,
                    phone:customer.phone,
                    email:customer.email,
                    source:'taxi-booking-system',
                    service:'Taxi',
                    destination:routeLabel(data),
                    travel_date:String(data.pickup).split('T')[0],
                    message:`Taxi booking: ${vehicle}, ${modeLabel(activeMode)}, ${routeLabel(data)}. Estimated fare ₹${price.toLocaleString('en-IN')}. ${customer.message || ''}`.trim(),
                    details:{trip_type:modeLabel(activeMode),taxi_type:vehicle,estimated_price:price,pickup:data.pickup,return_date:data.return||'',source_location:data.source,destination_location:data.destination||'',days:data.days||'',rental_package:data.package||'',transfer_type:data.transfer||''},
                    page:location.href
                })
            });
            const payload = await response.json();
            if (!response.ok || !payload.ok) throw new Error(payload.message || 'Unable to send booking.');
            status.className = 'hs-taxi-submit-status success';
            status.textContent = `Booking request #${payload.lead_id} received. Our taxi desk will contact you shortly.`;
            setTimeout(closeModal, 2600);
        } catch (problem) {
            status.className = 'hs-taxi-submit-status error';
            status.textContent = problem.message;
        } finally {
            button.disabled = false;
        }
    }

    function FormDataLike(container) {
        return [...container.querySelectorAll('input,select')].map(control => [control.name, control.value]);
    }
    function modeLabel(key) {
        return Object.fromEntries(modes)[key] || 'Taxi booking';
    }
    function routeLabel(data) {
        if (activeMode === 'local') return `${data.source} · ${data.package === '3' ? 'full day sightseeing' : `${data.package || 1} rental package`}`;
        if (activeMode === 'road') return `${data.source} · ${data.days} day road trip`;
        if (activeMode === 'transfer') return `${data.source} to ${data.destination} · ${data.transfer}`;
        return `${data.source} to ${data.destination}`;
    }
    function localDateTime(date) {
        const pad = number => String(number).padStart(2,'0');
        return `${date.getFullYear()}-${pad(date.getMonth()+1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
    }
});
