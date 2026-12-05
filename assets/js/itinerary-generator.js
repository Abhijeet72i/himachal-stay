document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('itineraryGeneratorForm');
    const result = document.getElementById('itineraryResult');
    const modal = document.getElementById('itineraryContactModal');
    const contactForm = document.getElementById('itineraryContactForm');
    if (!form || !result || !modal || !contactForm) return;

    let currentPlan = null;
    const formError = form.querySelector('.generator-form-error');
    const generateButton = form.querySelector('.generate-itinerary');

    const restoreSavedPlan = () => {
        try {
            const saved = JSON.parse(localStorage.getItem('hs_last_itinerary') || 'null');
            if (saved && Array.isArray(saved.days)) {
                currentPlan = saved;
                renderPlan(saved);
            }
        } catch {}
    };
    restoreSavedPlan();

    document.querySelectorAll('[data-place-group] input').forEach(input => {
        input.addEventListener('change', () => {
            if (!input.checked) return;
            const otherName = input.name === 'include_places' ? 'avoid_places' : 'include_places';
            const opposite = form.querySelector(`[name="${otherName}"][value="${CSS.escape(input.value)}"]`);
            if (opposite) opposite.checked = false;
        });
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        formError.textContent = '';
        const data = new FormData(form);
        const destinations = data.getAll('destination');
        if (!destinations.length) {
            formError.textContent = 'Choose at least one destination.';
            form.querySelector('[name="destination"]')?.focus();
            return;
        }
        const payload = {
            destination: destinations.join(', '),
            start_date: data.get('start_date'),
            duration: Number(data.get('duration')),
            origin: data.get('origin'),
            adults: Number(data.get('adults')),
            children: Number(data.get('children')),
            travel_style: data.get('travel_style'),
            pace: data.get('pace'),
            interests: data.getAll('interests'),
            daily_budget: Number(data.get('daily_budget') || 0),
            accommodation: data.get('accommodation'),
            include_transport: data.get('include_transport') === 'on',
            include_places: data.getAll('include_places'),
            avoid_places: data.getAll('avoid_places'),
            special_requirements: data.get('special_requirements')
        };

        generateButton.disabled = true;
        generateButton.querySelector('span').textContent = 'Building your Himachal route…';
        result.innerHTML = `<div class="itinerary-loading"><span></span><h2>Creating your custom itinerary</h2><p>Balancing routes, dates, pace, places and budget…</p></div>`;
        result.scrollIntoView({ behavior: 'smooth', block: 'start' });

        try {
            const response = await fetch('api/itinerary.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload)
            });
            const json = await response.json();
            if (!response.ok || !json.ok) throw new Error(json.message || 'Unable to generate the itinerary.');
            currentPlan = json.plan;
            renderPlan(currentPlan);
            try { localStorage.setItem('hs_last_itinerary', JSON.stringify(currentPlan)); } catch {}
        } catch (error) {
            result.innerHTML = `<div class="itinerary-empty"><span><i class="fa-solid fa-triangle-exclamation"></i></span><h2>We could not generate the plan</h2><p>${escapeHtml(error.message || 'Please check the details and try again.')}</p></div>`;
        } finally {
            generateButton.disabled = false;
            generateButton.querySelector('span').textContent = 'Generate my itinerary';
        }
    });

    result.addEventListener('click', event => {
        const enquiry = event.target.closest('[data-itinerary-enquiry]');
        const email = event.target.closest('[data-itinerary-email]');
        if (enquiry) openModal('enquiry');
        if (email) openModal('email');
    });

    modal.querySelectorAll('[data-close-itinerary-modal]').forEach(button => button.addEventListener('click', closeModal));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !modal.hidden) closeModal();
    });

    contactForm.addEventListener('submit', async event => {
        event.preventDefault();
        if (!currentPlan) return;
        const status = contactForm.querySelector('.modal-status');
        const submit = contactForm.querySelector('[type="submit"]');
        const data = new FormData(contactForm);
        const mode = data.get('mode');
        const name = String(data.get('name') || '').trim();
        const email = String(data.get('email') || '').trim();
        const phone = String(data.get('phone') || '').trim();
        const intent = String(data.get('intent') || 'Send an enquiry');
        if (!name || (mode === 'email' && !email) || (mode !== 'email' && !email && !phone)) {
            status.className = 'modal-status error';
            status.textContent = mode === 'email' ? 'Enter your name and email.' : 'Enter your name and an email or phone number.';
            return;
        }

        submit.disabled = true;
        status.className = 'modal-status';
        status.textContent = mode === 'email' ? 'Saving and emailing your itinerary…' : 'Sending your custom plan to our trip team…';
        const compactDays = currentPlan.days.map(day => ({
            day: day.day,
            date: day.date,
            region: day.region,
            title: day.title,
            stops: day.activities.map(activity => activity.title)
        }));
        const leadPayload = {
            name, email, phone,
            source: mode === 'email' ? 'custom-itinerary-email' : 'custom-itinerary-generator',
            service: intent.includes('Book') ? 'Custom tour booking' : 'Custom itinerary',
            destination: currentPlan.destination,
            travel_date: currentPlan.start_date,
            message: `${intent}: ${currentPlan.title}. Estimated price ₹${Number(currentPlan.pricing.total).toLocaleString('en-IN')}. ${currentPlan.special_requirements || ''}`.trim(),
            details: {
                itinerary_title: currentPlan.title,
                date_range: currentPlan.date_range,
                route: currentPlan.route,
                duration: currentPlan.duration,
                guests: Number(currentPlan.travelers.adults) + Number(currentPlan.travelers.children),
                adults: currentPlan.travelers.adults,
                children: currentPlan.travelers.children,
                style: currentPlan.style,
                pace: currentPlan.pace,
                accommodation: currentPlan.accommodation,
                estimate: currentPlan.pricing.total,
                include_places: currentPlan.included_places,
                avoid_places: currentPlan.avoided_places,
                itinerary_days: compactDays
            },
            page: location.href
        };

        try {
            const leadResponse = await fetch('api/lead.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(leadPayload)
            });
            const leadResult = await leadResponse.json();
            if (!leadResponse.ok || !leadResult.ok) throw new Error(leadResult.message || 'Unable to save your request.');

            if (mode === 'email') {
                const emailResponse = await fetch('api/email-itinerary.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ name, email, plan: currentPlan })
                });
                const emailResult = await emailResponse.json();
                if (!emailResponse.ok || !emailResult.ok) throw new Error(emailResult.message || 'Unable to email the itinerary.');
                status.textContent = `${emailResult.message} Lead reference: #${leadResult.lead_id}`;
            } else {
                status.textContent = `Your plan has been sent. Reference: #${leadResult.lead_id}. Our team will contact you shortly.`;
            }
            status.className = 'modal-status success';
            submit.textContent = 'Sent successfully ✓';
        } catch (error) {
            status.className = 'modal-status error';
            status.textContent = error.message || 'Unable to send. Please call or WhatsApp us.';
            submit.disabled = false;
        }
    });

    function openModal(mode) {
        contactForm.reset();
        contactForm.querySelector('[name="mode"]').value = mode;
        contactForm.querySelector('.modal-status').textContent = '';
        const title = modal.querySelector('#itineraryModalTitle');
        const copy = modal.querySelector('[data-modal-copy]');
        const intent = modal.querySelector('.booking-intent');
        const email = contactForm.querySelector('[name="email"]');
        const submit = contactForm.querySelector('[type="submit"]');
        submit.disabled = false;
        if (mode === 'email') {
            title.textContent = 'Email me this itinerary';
            copy.textContent = 'We will send the complete day-by-day plan and estimated price to your inbox.';
            intent.hidden = true;
            email.required = true;
            submit.innerHTML = 'Email my itinerary <i class="fa-solid fa-envelope"></i>';
        } else {
            title.textContent = 'Enquire or book this custom tour';
            copy.textContent = 'Your generated plan will reach our trip team with all selected preferences.';
            intent.hidden = false;
            email.required = false;
            submit.innerHTML = 'Send my itinerary <i class="fa-solid fa-arrow-right"></i>';
        }
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        setTimeout(() => contactForm.querySelector('[name="name"]').focus(), 50);
    }

    function closeModal() {
        modal.hidden = true;
        document.body.style.overflow = '';
    }

    function renderPlan(plan) {
        const money = value => `₹${Number(value || 0).toLocaleString('en-IN')}`;
        const dayCards = plan.days.map((day, index) => `
            <details class="day-card" ${index === 0 ? 'open' : ''}>
                <summary>
                    <span class="day-number">${String(day.day).padStart(2, '0')}</span>
                    <div><strong>${escapeHtml(day.title)}</strong><small>${escapeHtml(day.date_label)} · ${escapeHtml(day.region)}</small>${day.occasion !== 'Regular travel day' ? `<small class="occasion-tag">${escapeHtml(day.occasion)}</small>` : ''}</div>
                    <i class="fa-solid fa-chevron-down"></i>
                </summary>
                <div class="day-body">
                    ${day.activities.map(activity => `<div class="timeline-item"><time>${escapeHtml(activity.time)} · ${escapeHtml(activity.type)}</time><strong>${escapeHtml(activity.title)}</strong><p>${escapeHtml(activity.description)}</p></div>`).join('')}
                    <div class="day-meta"><span><i class="fa-solid fa-bed"></i> ${escapeHtml(day.stay)}</span><span><i class="fa-solid fa-utensils"></i> ${escapeHtml(day.meals)}</span></div>
                </div>
            </details>`).join('');
        const breakdown = plan.pricing.breakdown.map(item => `<li><span>${escapeHtml(item.label)}</span><strong>${money(item.amount)}</strong></li>`).join('');
        const include = plan.inclusions.map(item => `<li>${escapeHtml(item)}</li>`).join('');
        const exclude = plan.exclusions.map(item => `<li>${escapeHtml(item)}</li>`).join('');
        const travelers = Number(plan.travelers.adults) + Number(plan.travelers.children);
        result.innerHTML = `
            <article class="itinerary-generated">
                <header class="result-top">
                    <span><i class="fa-solid fa-circle-check"></i> Your smart itinerary is ready</span>
                    <h2>${escapeHtml(plan.title)}</h2>
                    <p><i class="fa-solid fa-route"></i> ${escapeHtml(plan.route)}</p>
                    <div class="result-price"><div><small>Estimated trip price</small><strong>${money(plan.pricing.total)}</strong><small>${money(plan.pricing.per_person)} per traveller</small></div><em>Customisable estimate</em></div>
                </header>
                <div class="result-badges"><span><i class="fa-regular fa-calendar"></i> ${escapeHtml(plan.date_range)}</span><span><i class="fa-solid fa-user-group"></i> ${travelers} traveller${travelers === 1 ? '' : 's'}</span><span><i class="fa-solid fa-gauge-high"></i> ${escapeHtml(plan.pace)}</span><span><i class="fa-solid fa-hotel"></i> ${escapeHtml(plan.accommodation)}</span>${plan.weekend_days ? `<span><i class="fa-solid fa-calendar-week"></i> ${plan.weekend_days} weekend day${plan.weekend_days === 1 ? '' : 's'}</span>` : ''}</div>
                <div class="season-alert"><i class="fa-solid fa-cloud-sun"></i><span><strong>Date & season guidance</strong><br>${escapeHtml(plan.season_note)}</span></div>
                <div class="result-section-title"><h3>Day-by-day plan</h3><span>${plan.duration} days · Edit by regenerating</span></div>
                <div class="day-list">${dayCards}</div>
                <div class="result-section-title"><h3>Estimated price</h3><span>INR · starting estimate</span></div>
                <section class="price-card"><ul>${breakdown}</ul><div class="price-total"><div><small>Total estimated package</small><strong>${money(plan.pricing.total)}</strong></div><span>${money(plan.pricing.daily_average)}/day</span></div><p class="budget-message">${escapeHtml(plan.pricing.budget_status)}</p></section>
                <div class="result-section-title"><h3>What is included?</h3></div>
                <div class="include-grid"><div><strong><i class="fa-solid fa-check"></i> Planned</strong><ul>${include}</ul></div><div><strong><i class="fa-solid fa-xmark"></i> Not included</strong><ul>${exclude}</ul></div></div>
                <p class="result-disclaimer">${escapeHtml(plan.disclaimer)}</p>
                <div class="result-actions"><button type="button" data-itinerary-enquiry><i class="fa-solid fa-paper-plane"></i> Send enquiry or book custom tour</button><button type="button" data-itinerary-email><i class="fa-solid fa-envelope"></i> Email me this itinerary</button></div>
            </article>`;
        result.scrollTop = 0;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[character]));
    }
});
