(function () {
    const priorFetch = window.fetch.bind(window);
    const vehicleRates = {
        'Sedan': 3800,
        'Ertiga': 5200,
        'Innova Crysta': 6000,
        'Tempo Traveller': 8000,
        '4x4 SUV': 9000,
        'Self-arranged / no vehicle': 0
    };

    window.fetch = async function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';
        if (!url.includes('api/itinerary.php') || !options.body) return priorFetch(resource, options);
        let request;
        try { request = JSON.parse(options.body); } catch { return priorFetch(resource, options); }

        const form = document.getElementById('itineraryGeneratorForm');
        const vehicle = form?.querySelector('[name="vehicle_type"]')?.value || 'Sedan';
        const transportEnabled = Boolean(request.include_transport) && vehicle !== 'Self-arranged / no vehicle';
        request.include_transport = transportEnabled;

        const response = await priorFetch(resource, { ...options, body: JSON.stringify(request) });
        let json;
        try { json = await response.clone().json(); } catch { return response; }
        if (!json?.ok || !json.plan) return response;

        const plan = json.plan;
        const days = Number(plan.duration) || 1;
        const adults = Number(plan.travelers.adults) || 1;
        const children = Number(plan.travelers.children) || 0;
        const travelers = adults + children;
        const rooms = Math.max(1, Math.ceil(travelers / 2));
        const mealsEnabled = form?.querySelector('[name="include_meals"]')?.checked || false;
        const mealPreference = form?.querySelector('[name="meal_preference"]')?.value || 'Vegetarian';
        const activities = [...form?.querySelectorAll('[name="optional_activities"]:checked') || []].map(input => input.value);
        const includes = [...form?.querySelectorAll('[name="include_places"]:checked') || []].map(input => input.value);
        const avoids = [...form?.querySelectorAll('[name="avoid_places"]:checked') || []].map(input => input.value);

        adjustBreakdown(plan, item => String(item.label).includes('transport') || String(item.label).includes('Transport'), {
            label: transportEnabled ? `${vehicle} private transport (${days} days)` : 'Self-arranged transport',
            amount: transportEnabled ? (vehicleRates[vehicle] || 0) * days : 0
        });

        adjustBreakdown(plan, item => String(item.label).includes('Meals allowance'), {
            label: mealsEnabled ? `${mealPreference} meal plan (${travelers} travellers)` : 'Meals not included',
            amount: mealsEnabled ? 700 * travelers * days : 0
        });

        if (plan.accommodation === 'Budget hotel') {
            adjustBreakdown(plan, item => String(item.label).startsWith('Accommodation'), {
                label: `Standard rooms (${days - 1} nights, ${rooms} room${rooms === 1 ? '' : 's'})`,
                amount: 2500 * rooms * Math.max(0, days - 1)
            });
        }

        plan.vehicle_type = vehicle;
        plan.transport = transportEnabled;
        plan.meals_included = mealsEnabled;
        plan.meal_preference = mealsEnabled ? mealPreference : 'Meals not included';
        plan.optional_activities = activities;
        plan.included_places = includes;
        plan.avoided_places = avoids;
        plan.days.forEach(day => {
            day.meals = mealsEnabled
                ? `${mealPreference} meal plan · ₹700 per person/day allowance`
                : 'Meals not included · local restaurant suggestions available';
        });

        rebuildDayPlan(plan, includes, avoids, activities);
        if (activities.length) {
            plan.pricing.breakdown.push({ label: `Optional seasonal activities (${activities.length}) — ask expert`, amount: 0 });
        }
        recalculatePrice(plan);
        window.HS_CURRENT_ITINERARY = plan;
        window.setTimeout(() => enhanceGeneratedResult(plan), 80);

        return new Response(JSON.stringify(json), {
            status: response.status,
            statusText: response.statusText,
            headers: { 'Content-Type': 'application/json; charset=utf-8' }
        });
    };

    function adjustBreakdown(plan, predicate, replacement) {
        const line = plan.pricing.breakdown.find(predicate);
        if (line) {
            plan.pricing.total = Number(plan.pricing.total) - Number(line.amount || 0) + Number(replacement.amount || 0);
            line.label = replacement.label;
            line.amount = replacement.amount;
        } else {
            plan.pricing.breakdown.push(replacement);
            plan.pricing.total = Number(plan.pricing.total) + Number(replacement.amount || 0);
        }
    }

    function recalculatePrice(plan) {
        const travelers = Math.max(1, Number(plan.travelers.adults) + Number(plan.travelers.children));
        plan.pricing.total = Math.max(0, Math.round(Number(plan.pricing.total) / 100) * 100);
        plan.pricing.per_person = Math.round(plan.pricing.total / travelers / 100) * 100;
        plan.pricing.daily_average = Math.round(plan.pricing.total / Math.max(1, plan.duration) / 100) * 100;
        const budget = Number(plan.pricing.budget_total || 0);
        if (budget > 0) {
            plan.pricing.budget_status = plan.pricing.total <= budget
                ? 'This estimate is within your selected budget.'
                : 'This estimate is above your selected budget; remove distant stops, choose a smaller vehicle, or reduce paid inclusions.';
        }
    }

    function rebuildDayPlan(plan, includes, avoids, activities) {
        const regionByPlace = window.HS_ITINERARY_PLACE_REGIONS || {};
        const avoidSet = new Set(avoids.map(item => item.toLowerCase()));
        plan.days.forEach(day => {
            day.activities = day.activities.filter(activity => {
                const title = String(activity.title).toLowerCase();
                return ![...avoidSet].some(place => title.includes(place) || place.includes(title));
            });
        });

        const earlyArrival = {
            'Shimla': ['The Ridge','Mall Road','Kali Bari Temple','Jakhoo Temple'],
            'Manali': ['Hadimba Temple','Old Manali','Vashisht Hot Springs'],
            'Dharamshala': ['Tsuglagkhang Complex','St. John in the Wilderness','Naddi Viewpoint'],
            'Dalhousie': ['Gandhi Chowk','St. John’s Church','Panchpula'],
            'Kinnaur': ['Sangla Valley','Kamru Fort'],
            'Spiti': ['Kaza','Key Monastery']
        };
        const first = plan.days[0];
        if (first) {
            const suggestions = (earlyArrival[first.region] || []).filter(place => !avoidSet.has(place.toLowerCase()));
            suggestions.forEach((place, index) => {
                if (!first.activities.some(activity => activity.title === place)) {
                    first.activities.push({
                        time: ['15:00','16:15','17:30','18:30'][index] || '18:30',
                        title: place,
                        description: index < 3
                            ? `Easy first-day visit after arrival and check-in, subject to your arrival time.`
                            : 'Optional if you arrive early and have enough daylight.',
                        type: index < 3 ? 'Arrival sightseeing' : 'Extra time'
                    });
                }
            });
            first.title = `${first.region} arrival and local sightseeing`;
        }

        includes.forEach((place, index) => {
            if (plan.days.some(day => day.activities.some(activity => activity.title === place))) return;
            const region = regionByPlace[place];
            const candidates = plan.days.filter(day => !region || day.region === region);
            const day = candidates[index % Math.max(1, candidates.length)] || plan.days[index % plan.days.length];
            day?.activities.push({
                time: '14:30',
                title: place,
                description: 'Selected as a must-visit stop. Final timing is balanced with road conditions and the day’s route.',
                type: 'Must visit'
            });
        });

        activities.forEach((activity, index) => {
            const region = regionByPlace[activity];
            let candidates = plan.days.filter((day, dayIndex) => dayIndex > 0 && (!region || day.region === region));
            if (!candidates.length) candidates = plan.days.filter(day => !region || day.region === region);
            const day = candidates[index % Math.max(1, candidates.length)] || plan.days[Math.min(index + 1, plan.days.length - 1)];
            day?.activities.push({
                time: '11:00',
                title: activity,
                description: 'Optional seasonal activity. Availability, safety conditions and price will be confirmed by a Himachal Stay expert.',
                type: 'Adventure · price on request'
            });
            if (day) day.title = `${day.region} sightseeing and adventure`;
        });
    }

    function enhanceGeneratedResult(plan) {
        const result = document.getElementById('itineraryResult');
        const actions = result?.querySelector('.result-actions');
        if (!result || !actions) return;
        const badges = result.querySelector('.result-badges');
        if (badges && !badges.querySelector('[data-vehicle-badge]')) {
            badges.insertAdjacentHTML('beforeend', `<span data-vehicle-badge><i class="fa-solid fa-car-side"></i> ${escapeHtml(plan.vehicle_type)}</span><span><i class="fa-solid fa-utensils"></i> ${escapeHtml(plan.meal_preference)}</span>`);
        }
        if (plan.optional_activities?.length && !result.querySelector('.activity-expert-card')) {
            actions.insertAdjacentHTML('beforebegin', `<section class="activity-expert-card"><div><span><i class="fa-solid fa-person-skiing"></i></span><div><strong>Seasonal activities selected</strong><p>${plan.optional_activities.map(escapeHtml).join(' · ')}</p><small>Prices depend on season, weather, operator and safety conditions.</small></div></div><nav><a href="tel:+919816075319"><i class="fa-solid fa-phone"></i> Ask expert</a><a href="https://wa.me/919816075319?text=${encodeURIComponent(`Hello Himachal Stay, please quote these activities for ${plan.title}: ${plan.optional_activities.join(', ')}`)}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a></nav></section>`);
        }
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[character]));
    }
})();

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('itineraryGeneratorForm');
    const modal = document.getElementById('itineraryContactModal');
    const contactForm = document.getElementById('itineraryContactForm');
    if (!form || !modal || !contactForm) return;

    const places = {
        'Shimla':['The Ridge','Mall Road','Christ Church','Jakhoo Temple','Viceregal Lodge','Kufri','Green Valley','Naldehra','Mashobra','Sankat Mochan Temple','Chail','Army Museum','Kali Bari Temple'],
        'Manali':['Hadimba Temple','Old Manali','Solang Valley','Atal Tunnel','Sissu','Rohtang Pass','Jogini Waterfalls','Vashisht Hot Springs','Naggar Castle','Koksar','Kasol','Manikaran','Malana Village'],
        'Spiti':['Key Monastery','Chandratal Lake','Dhankar Monastery & Fort','Tabo Monastery','Hikkim','Komic','Langza','Chicham Bridge','Pin Valley National Park','Gue Monastery'],
        'Kinnaur':['Chitkul','Rakcham Village','Kalpa','Sangla Valley','Kamru Fort','Nako Village & Lake','Sarahan','Reckong Peo'],
        'Dharamshala':['Tsuglagkhang Complex','Triund Hill','Bhagsunag Waterfall & Temple','St. John in the Wilderness','HPCA Cricket Stadium','Naddi Viewpoint','Norbulingka Institute'],
        'Dalhousie':['Khajjiar','Dainkund Peak','Panchpula','Gandhi Chowk','St. John’s Church']
    };
    const activities = {
        'Shimla':['River Rafting','Paragliding','Adventure Park','Horse Riding','Jungle Safari','Mountain Cycling','ATV Rides','Ski','Zip Lining','Ice Skating (Winter)','Skiing (Winter)','Snow Tubing (Winter)','Sledging on Ice (Winter)'],
        'Manali':['River Rafting','Paragliding','Hot Air Balloon','Horse Riding','Yak Riding','ATV Rides (Best in Himachal)','Zip Lining (Longest in Himachal)','Skiing (Winter)','Tube Slide (Winter)','Sledging on Ice (Winter)','Zorbing Activity'],
        'Dharamshala':['Paragliding','Trekking','Jungle Safari Ride','Paragliding in Khajjiar','Zorbing Activity']
    };
    const interestKeywords = {
        'Nature':['Green Valley','Naldehra','Mashobra','Sissu','Jogini Waterfalls','Chandratal Lake','Pin Valley National Park','Chitkul','Rakcham Village','Naddi Viewpoint','Khajjiar'],
        'Adventure':['Solang Valley','Rohtang Pass','Triund Hill','Chandratal Lake','Pin Valley National Park'],
        'Photography':['The Ridge','Green Valley','Sissu','Langza','Chicham Bridge','Kalpa','Chitkul','Naddi Viewpoint'],
        'Culture':['Christ Church','Viceregal Lodge','Naggar Castle','Tabo Monastery','Kamru Fort','Tsuglagkhang Complex','Norbulingka Institute'],
        'Local cuisine':['Mall Road','Old Manali','Kasol','McLeod Ganj','Gandhi Chowk'],
        'Markets':['Mall Road','Old Manali','Reckong Peo','Gandhi Chowk'],
        'Hiking':['Jakhoo Temple','Jogini Waterfalls','Triund Hill','Dainkund Peak'],
        'Spiritual':['Jakhoo Temple','Kali Bari Temple','Manikaran','Key Monastery','Tabo Monastery','Gue Monastery','Tsuglagkhang Complex'],
        'History':['Viceregal Lodge','Army Museum','Naggar Castle','Dhankar Monastery & Fort','Kamru Fort','St. John in the Wilderness'],
        'Cafes':['Mall Road','Old Manali','Kasol'],
        'Camping':['Chandratal Lake','Pin Valley National Park'],
        'Relaxation':['Mashobra','Naldehra','Sissu','Rakcham Village','Naddi Viewpoint','Khajjiar']
    };
    const regionMap = {};
    Object.entries(places).forEach(([region, list]) => list.forEach(place => regionMap[place] = region));
    Object.entries(activities).forEach(([region, list]) => list.forEach(activity => regionMap[activity] = region));
    window.HS_ITINERARY_PLACE_REGIONS = regionMap;

    rebuildPlaceGroups();
    addVehicleAndMealControls();
    addActivityControls();
    bindConnectedControls();
    bindReliableContactWorkflow();
    refreshAll();

    function rebuildPlaceGroups() {
        form.querySelectorAll('[data-place-group]').forEach(group => {
            const name = group.dataset.placeGroup === 'avoid' ? 'avoid_places' : 'include_places';
            group.innerHTML = Object.entries(places).map(([region, list]) =>
                `<section class="location-place-group" data-location-group="${region}"><strong>${region === 'Spiti' ? 'Spiti Valley' : (region === 'Dharamshala' ? 'Dharamshala & McLeod Ganj' : region)}</strong><div>${list.map(place => `<label><input type="checkbox" name="${name}" value="${escapeAttribute(place)}"><span><i class="fa-solid fa-${name === 'avoid_places' ? 'xmark' : 'plus'}"></i>${escapeHtml(place)}</span></label>`).join('')}</div></section>`
            ).join('');
        });
    }

    function addVehicleAndMealControls() {
        const transport = form.querySelector('.transport-toggle');
        if (!transport || form.querySelector('[name="vehicle_type"]')) return;
        const controls = document.createElement('div');
        controls.className = 'transport-meal-controls';
        controls.innerHTML = `<label>Vehicle type<select name="vehicle_type"><option>Sedan</option><option>Ertiga</option><option>Innova Crysta</option><option>Tempo Traveller</option><option>4x4 SUV</option><option>Self-arranged / no vehicle</option></select><small data-vehicle-price>₹3,800/day</small></label>
            <div class="meal-control"><label class="transport-toggle"><span><strong>Include meal plan</strong><small>₹700 per person/day</small></span><input type="checkbox" name="include_meals"><i></i></label><label class="meal-preference" hidden>Meal preference<select name="meal_preference"><option>Vegetarian</option><option>Non-vegetarian</option><option>Mixed veg & non-veg</option></select></label></div>`;
        transport.after(controls);
        controls.querySelector('[name="vehicle_type"]').addEventListener('change', event => {
            const prices = {'Sedan':3800,'Ertiga':5200,'Innova Crysta':6000,'Tempo Traveller':8000,'4x4 SUV':9000,'Self-arranged / no vehicle':0};
            controls.querySelector('[data-vehicle-price]').textContent = prices[event.target.value] ? `₹${prices[event.target.value].toLocaleString('en-IN')}/day` : 'No vehicle charge';
            if (event.target.value === 'Self-arranged / no vehicle') form.querySelector('[name="include_transport"]').checked = false;
        });
        controls.querySelector('[name="include_meals"]').addEventListener('change', event => {
            controls.querySelector('.meal-preference').hidden = !event.target.checked;
        });
        const accommodation = form.querySelector('[name="accommodation"]');
        accommodation?.insertAdjacentHTML('afterend','<small class="room-price-note">Standard room starts around ₹2,500 for two people. Family/group room charges depend on room configuration. Meals are ₹700 per person/day.</small>');
    }

    function addActivityControls() {
        const special = form.querySelector('[name="special_requirements"]')?.closest('label');
        if (!special || form.querySelector('.activity-choice-field')) return;
        const field = document.createElement('fieldset');
        field.className = 'activity-choice-field';
        field.innerHTML = `<legend>Optional activities</legend><p class="legend-note">Seasonal and weather-dependent. Select activities now; an expert will confirm availability and price.</p><div class="activity-groups">${Object.entries(activities).map(([region,list]) => `<section data-activity-region="${region}"><strong>${region}</strong><div>${list.map(activity => `<label><input type="checkbox" name="optional_activities" value="${escapeAttribute(activity)}"><span><i class="fa-solid fa-plus"></i>${escapeHtml(activity)}</span></label>`).join('')}</div></section>`).join('')}</div><div class="activity-help"><span><i class="fa-solid fa-circle-info"></i> Price on demand / depends on season</span><a href="tel:+919816075319"><i class="fa-solid fa-phone"></i> Ask expert</a><a href="https://wa.me/919816075319?text=Hello%20Himachal%20Stay%2C%20I%20need%20activity%20prices" target="_blank"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a></div>`;
        special.before(field);
    }

    function bindConnectedControls() {
        form.addEventListener('change', event => {
            if (event.target.matches('[name="destination"],[name="all_himachal"],[name="interests"],[name="include_places"],[name="avoid_places"],[name="optional_activities"]')) {
                if (event.target.matches('[name="include_places"],[name="avoid_places"]') && event.target.checked) {
                    const opposite = event.target.name === 'include_places' ? 'avoid_places' : 'include_places';
                    [...form.querySelectorAll(`[name="${opposite}"]`)].find(input => input.value === event.target.value)?.click();
                }
                refreshAll();
            }
        });
        form.addEventListener('click', event => {
            const remove = event.target.closest('[data-remove-v4]');
            const suggestion = event.target.closest('[data-suggest-v4]');
            if (remove) {
                const input = [...form.querySelectorAll(`[name="${remove.dataset.group}_places"]`)].find(item => item.value === remove.dataset.removeV4);
                if (input) input.checked = false;
                refreshAll();
            }
            if (suggestion) {
                const input = [...form.querySelectorAll('[name="include_places"]')].find(item => item.value === suggestion.dataset.suggestV4);
                if (input) input.checked = true;
                refreshAll();
            }
        }, true);
    }

    function selectedRegions() {
        if (form.querySelector('[name="all_himachal"]')?.checked) return new Set(Object.keys(places));
        return new Set([...form.querySelectorAll('[name="destination"]:checked')].map(input => input.value));
    }

    function refreshAll() {
        const regions = selectedRegions();
        form.querySelectorAll('[data-location-group]').forEach(group => group.hidden = !regions.has(group.dataset.locationGroup));
        form.querySelectorAll('[data-activity-region]').forEach(group => group.hidden = !regions.has(group.dataset.activityRegion));
        updateTray('include');
        updateTray('avoid');
        updateSuggestions(regions);
    }

    function updateTray(group) {
        const tray = form.querySelector(`[data-selected-for="${group}"]`);
        if (!tray) return;
        const selected = [...form.querySelectorAll(`[name="${group}_places"]:checked`)];
        tray.innerHTML = selected.length ? selected.map(input => `<button type="button" data-group="${group}" data-remove-v4="${escapeAttribute(input.value)}"><span>${escapeHtml(input.value)}</span><i class="fa-solid fa-xmark"></i></button>`).join('') : '<small>No places selected yet.</small>';
    }

    function updateSuggestions(regions) {
        const box = form.querySelector('.interest-suggestions');
        if (!box) return;
        const selectedInterests = [...form.querySelectorAll('[name="interests"]:checked')].map(input => input.value);
        const used = new Set([...form.querySelectorAll('[name="include_places"]:checked,[name="avoid_places"]:checked')].map(input => input.value));
        const suggested = [...new Set(selectedInterests.flatMap(interest => interestKeywords[interest] || []))]
            .filter(place => regions.has(regionMap[place]) && !used.has(place)).slice(0,10);
        box.innerHTML = suggested.length ? `<strong><i class="fa-solid fa-wand-magic-sparkles"></i> Suggested for your interests</strong><div>${suggested.map(place => `<button type="button" data-suggest-v4="${escapeAttribute(place)}"><i class="fa-solid fa-plus"></i>${escapeHtml(place)}</button>`).join('')}</div>` : '<small>Select interests to see suggested places.</small>';
    }

    function bindReliableContactWorkflow() {
        document.addEventListener('click', event => {
            const enquiry = event.target.closest('[data-itinerary-enquiry]');
            const email = event.target.closest('[data-itinerary-email]');
            if (!enquiry && !email) return;
            event.preventDefault();
            event.stopImmediatePropagation();
            openContact(email ? 'email' : 'enquiry');
        }, true);
        modal.querySelectorAll('[data-close-itinerary-modal]').forEach(button => button.addEventListener('click', () => {
            modal.hidden = true;
            document.body.style.overflow = '';
        }, true));
        contactForm.addEventListener('submit', submitContact, true);
    }

    function openContact(mode) {
        contactForm.reset();
        contactForm.querySelector('[name="mode"]').value = mode;
        contactForm.querySelector('.modal-status').textContent = '';
        contactForm.querySelector('.booking-intent').hidden = mode === 'email';
        contactForm.querySelector('[name="email"]').required = mode === 'email';
        modal.querySelector('#itineraryModalTitle').textContent = mode === 'email' ? 'Email me this itinerary' : 'Enquire or book this custom tour';
        modal.querySelector('[data-modal-copy]').textContent = mode === 'email' ? 'Enter your email and we will send the full itinerary.' : 'Enter your phone or email so our team can contact you about this exact plan.';
        contactForm.querySelector('[type="submit"]').innerHTML = mode === 'email' ? 'Email my itinerary <i class="fa-solid fa-envelope"></i>' : 'Send to Himachal Stay <i class="fa-solid fa-arrow-right"></i>';
        contactForm.querySelector('[type="submit"]').disabled = false;
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    async function submitContact(event) {
        event.preventDefault();
        event.stopImmediatePropagation();
        const plan = window.HS_CURRENT_ITINERARY;
        if (!plan) return;
        const data = new FormData(contactForm);
        const mode = data.get('mode');
        const name = String(data.get('name') || '').trim();
        const email = String(data.get('email') || '').trim();
        const phone = String(data.get('phone') || '').trim();
        const intent = mode === 'email' ? 'Email itinerary' : String(data.get('intent') || 'Send an enquiry');
        const status = contactForm.querySelector('.modal-status');
        if (!name || (mode === 'email' ? !email : (!email && !phone))) {
            status.className = 'modal-status error';
            status.textContent = mode === 'email' ? 'Enter your name and email.' : 'Enter your name and a phone number or email.';
            return;
        }
        const submit = contactForm.querySelector('[type="submit"]');
        submit.disabled = true;
        status.className = 'modal-status';
        status.textContent = 'Sending your itinerary…';
        const details = {
            itinerary_title: plan.title, date_range: plan.date_range, route: plan.route,
            duration: plan.duration, guests: Number(plan.travelers.adults) + Number(plan.travelers.children),
            adults: plan.travelers.adults, children: plan.travelers.children, style: plan.style, pace: plan.pace,
            accommodation: plan.accommodation, vehicle_type: plan.vehicle_type, meals: plan.meal_preference,
            estimate: plan.pricing.total, include_places: plan.included_places, avoid_places: plan.avoided_places,
            optional_activities: plan.optional_activities,
            itinerary_days: plan.days.map(day => ({day:day.day,date:day.date,region:day.region,title:day.title,stops:day.activities.map(item => item.title)}))
        };
        try {
            const leadResponse = await fetch('/api/lead.php', {
                method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json'},
                body:JSON.stringify({name,email,phone,source:mode === 'email'?'custom-itinerary-email':'custom-itinerary-generator',service:intent.includes('Book')?'Custom tour booking':'Custom itinerary',destination:plan.destination,travel_date:plan.start_date,message:`${intent}: ${plan.title}. Estimate ₹${Number(plan.pricing.total).toLocaleString('en-IN')}.`,details,page:location.href})
            });
            const lead = await leadResponse.json();
            if (!leadResponse.ok || !lead.ok) throw new Error(lead.message || 'Unable to save the enquiry.');
            if (mode === 'email') {
                const emailResponse = await fetch('/api/email-itinerary.php', {method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({name,email,plan})});
                const emailed = await emailResponse.json();
                if (!emailResponse.ok || !emailed.ok) throw new Error(emailed.message || 'Unable to email the itinerary.');
            }
            status.className = 'modal-status success';
            status.textContent = `${mode === 'email' ? 'Itinerary emailed and saved' : 'Enquiry saved'} successfully. Reference: #${lead.lead_id}`;
            submit.textContent = 'Sent successfully ✓';
        } catch (error) {
            status.className = 'modal-status error';
            status.textContent = error.message || 'Unable to send. Please call or WhatsApp us.';
            submit.disabled = false;
        }
    }

    function escapeHtml(value) { return String(value ?? '').replace(/[&<>"']/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[character])); }
    function escapeAttribute(value) { return escapeHtml(value); }
});
