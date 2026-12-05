document.addEventListener('DOMContentLoaded', () => {
    const modal = document.createElement('div');
    modal.className = 'hs-lead-modal';
    modal.innerHTML = `
        <div class="hs-lead-dialog" role="dialog" aria-modal="true" aria-labelledby="hsLeadTitle">
            <button class="hs-lead-close" type="button" aria-label="Close">×</button>
            <div class="hs-lead-icon">✦</div>
            <h2 id="hsLeadTitle">Plan with a Himachal expert</h2>
            <p class="hs-lead-intro">Share your contact details and we’ll help with availability, pricing, and a custom plan.</p>
            <form id="hsLeadForm">
                <input type="hidden" name="source" value="booking-popup">
                <input type="hidden" name="service" value="Tour">
                <input type="hidden" name="destination" value="">
                <input type="hidden" name="travel_date" value="">
                <input type="hidden" name="details" value="{}">
                <input class="hs-trap" name="website" tabindex="-1" autocomplete="off">
                <div class="hs-field-row"><label>Your name<input name="name" required autocomplete="name"></label><label>Phone number<input name="phone" autocomplete="tel"></label></div>
                <label>Email address<input type="email" name="email" autocomplete="email"></label>
                <label>Anything else we should know?<textarea name="message" rows="3" placeholder="Number of travellers, pickup city, preferences…"></textarea></label>
                <div class="hs-form-status" aria-live="polite"></div>
                <button class="hs-submit" type="submit">Send my request <span>→</span></button>
            </form>
        </div>`;
    document.body.appendChild(modal);

    const form = modal.querySelector('form');
    const status = modal.querySelector('.hs-form-status');
    const openModal = (context = {}) => {
        form.reset();
        form.elements.source.value = context.source || 'booking-popup';
        form.elements.service.value = context.service || 'Tour enquiry';
        form.elements.destination.value = context.destination || '';
        form.elements.travel_date.value = context.travel_date || '';
        form.elements.details.value = JSON.stringify(context.details || {});
        modal.querySelector('h2').textContent = context.title || 'Plan with a Himachal expert';
        status.textContent = '';
        status.className = 'hs-form-status';
        modal.classList.add('open');
        document.body.classList.add('hs-modal-open');
        setTimeout(() => form.elements.name.focus(), 80);
    };
    const closeModal = () => {
        modal.classList.remove('open');
        document.body.classList.remove('hs-modal-open');
    };
    modal.querySelector('.hs-lead-close').addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeModal(); });

    const sendLead = async (payload, resultNode, submitButton) => {
        resultNode.textContent = 'Sending your request…';
        resultNode.className = 'hs-form-status';
        submitButton.disabled = true;
        try {
            payload.page = location.href;
            const response = await fetch('api/lead.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (!response.ok || !result.ok) throw new Error(result.message || 'Unable to send your request.');
            resultNode.textContent = result.message;
            resultNode.className = 'hs-form-status success';
            submitButton.textContent = 'Request received ✓';
            return true;
        } catch (error) {
            resultNode.textContent = error.message || 'Something went wrong. Please call us instead.';
            resultNode.className = 'hs-form-status error';
            return false;
        } finally {
            submitButton.disabled = false;
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(form).entries());
        try { data.details = JSON.parse(data.details || '{}'); } catch { data.details = {}; }
        const button = form.querySelector('.hs-submit');
        if (await sendLead(data, status, button)) {
            form.querySelectorAll('input:not([type=hidden]), textarea').forEach((field) => field.value = '');
        }
    });

    document.querySelectorAll('[data-booking-form]').forEach((bookingForm) => {
        const button = bookingForm.querySelector(':scope > button:last-of-type');
        button?.addEventListener('click', (event) => {
            event.preventDefault();
            const service = bookingForm.dataset.bookingForm || 'tour';
            const labels = [...bookingForm.querySelectorAll('[data-booking-label]')].map((node) => node.textContent.trim()).filter((value) => value && value !== 'Select');
            const date = bookingForm.querySelector('input[type=date]')?.value || '';
            const summary = [...bookingForm.querySelectorAll('strong')].map((node) => node.textContent.trim()).filter(Boolean).slice(0, 8);
            openModal({
                source: 'homepage-booking-bar',
                service: service.charAt(0).toUpperCase() + service.slice(1),
                destination: labels[0] || '',
                travel_date: date,
                details: { selections: summary },
                title: `Request a ${service} booking`
            });
        });
    });

    const customButton = document.querySelector('.custom-destination-form > button');
    customButton?.addEventListener('click', (event) => {
        event.preventDefault();
        const destination = document.querySelector('.custom-destination-form [data-simple-location-select] button span')?.textContent.trim();
        openModal({
            source: 'custom-planner-popup',
            service: 'Custom tour plan',
            destination: destination === 'Select Your Location' ? '' : destination,
            title: 'Build your custom Himachal itinerary'
        });
    });

    document.querySelectorAll('.contact-form-card').forEach((contactForm) => {
        contactForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = contactForm.querySelector('[type=submit]');
            let resultNode = contactForm.querySelector('.hs-form-status');
            if (!resultNode) {
                resultNode = document.createElement('div');
                resultNode.className = 'hs-form-status';
                button.before(resultNode);
            }
            const data = Object.fromEntries(new FormData(contactForm).entries());
            data.source = 'contact-page';
            data.service = 'Contact enquiry';
            if (await sendLead(data, resultNode, button)) contactForm.reset();
        });
    });

    const chat = document.createElement('div');
    chat.className = 'hs-chat';
    chat.innerHTML = `<button class="hs-chat-toggle" aria-label="Open booking assistant"><span>✦</span><b>Plan your trip</b></button>
        <section class="hs-chat-panel" aria-label="Booking assistant">
            <header><div><strong>Himachal booking assistant</strong><small>Usually replies soon</small></div><button type="button" aria-label="Close">×</button></header>
            <div class="hs-chat-body"><p>Namaste! What can we help you arrange?</p>
                <div class="hs-chat-options">
                    <button data-service="Tour booking">Tour package</button><button data-service="Hotel booking">Hotel stay</button>
                    <button data-service="Taxi booking">Taxi</button><button data-service="Rental accessories">Rental equipment</button>
                    <button data-service="Custom tour plan">Custom itinerary</button>
                </div>
                <small>Select an option and leave your details. Your request goes directly to our admin inbox.</small>
            </div>
        </section>`;
    document.body.appendChild(chat);
    const chatPanel = chat.querySelector('.hs-chat-panel');
    chat.querySelector('.hs-chat-toggle').addEventListener('click', () => chatPanel.classList.toggle('open'));
    chat.querySelector('header button').addEventListener('click', () => chatPanel.classList.remove('open'));
    chat.querySelectorAll('[data-service]').forEach((button) => button.addEventListener('click', () => {
        chatPanel.classList.remove('open');
        openModal({ source: 'booking-chatbot', service: button.dataset.service, title: button.dataset.service });
    }));
});
