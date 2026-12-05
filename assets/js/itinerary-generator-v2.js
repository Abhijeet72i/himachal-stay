(function () {
    const originalFetch = window.fetch.bind(window);
    window.fetch = async function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';
        if (!url.includes('api/itinerary.php') || !options.body) {
            return originalFetch(resource, options);
        }
        let request;
        try { request = JSON.parse(options.body); } catch { return originalFetch(resource, options); }

        const form = document.getElementById('itineraryGeneratorForm');
        const allHimachal = form?.querySelector('[name="all_himachal"]')?.checked;
        const tripType = form?.querySelector('[name="holiday_type"]:checked')?.value || 'normal';
        const occasion = form?.querySelector('[name="occasion_name"]')?.value.trim() || '';
        const noAccommodation = form?.querySelector('[name="accommodation"]')?.value === 'No accommodation required';
        const originalAccommodation = request.accommodation;

        if (allHimachal) {
            const days = Number(request.duration) || 1;
            request.destination = days >= 9
                ? 'Shimla, Manali, Kinnaur, Spiti'
                : (days >= 6 ? 'Shimla, Manali, Dharamshala, Dalhousie' : 'Shimla, Manali, Dharamshala');
        }
        if (noAccommodation) request.accommodation = 'Budget hotel';
        if (tripType === 'special' && occasion) {
            request.special_requirements = `${occasion}. ${request.special_requirements || ''}`.trim();
        }

        const response = await originalFetch(resource, { ...options, body: JSON.stringify(request) });
        let data;
        try { data = await response.clone().json(); } catch { return response; }
        if (!data?.ok || !data.plan) return response;

        const plan = data.plan;
        plan.holiday_type = tripType;
        if (allHimachal) {
            plan.title = `${plan.duration}-Day All Himachal Tour Itinerary`;
            plan.destination = 'All Himachal circuit';
        }
        const typeNotes = {
            weekend: 'Weekend trip selected: sightseeing starts early and keeps the route compact to reduce peak-hour traffic.',
            normal: 'Normal-days trip selected: the route uses balanced sightseeing and transfer times.',
            special: `Special occasion plan${occasion ? ` for ${occasion}` : ''}: allow time for celebration arrangements and private experiences.`
        };
        plan.season_note = `${typeNotes[tripType]} ${plan.season_note}`;

        if (noAccommodation) {
            const accommodationLine = plan.pricing.breakdown.find(item => String(item.label).startsWith('Accommodation'));
            const deduction = Number(accommodationLine?.amount || 0);
            if (accommodationLine) {
                accommodationLine.label = 'No accommodation required';
                accommodationLine.amount = 0;
            }
            plan.pricing.total = Math.max(0, Number(plan.pricing.total) - deduction);
            const travelers = Math.max(1, Number(plan.travelers.adults) + Number(plan.travelers.children));
            plan.pricing.per_person = Math.round(plan.pricing.total / travelers / 100) * 100;
            plan.pricing.daily_average = Math.round(plan.pricing.total / Math.max(1, plan.duration) / 100) * 100;
            plan.accommodation = 'No accommodation required';
            plan.days.forEach(day => {
                if (!String(day.stay).toLowerCase().includes('checkout')) day.stay = 'Stay arranged by traveller';
            });
            plan.inclusions = plan.inclusions.filter(item => !String(item).toLowerCase().includes(originalAccommodation.toLowerCase()));
            plan.inclusions.unshift('Accommodation not included, as requested');
            const budget = Number(plan.pricing.budget_total || 0);
            if (budget > 0) {
                plan.pricing.budget_status = plan.pricing.total <= budget
                    ? 'This estimate is within your selected budget.'
                    : 'This estimate is above your selected budget; shared transport or fewer paid activities may help.';
            }
        }

        return new Response(JSON.stringify(data), {
            status: response.status,
            statusText: response.statusText,
            headers: response.headers
        });
    };
})();

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('itineraryGeneratorForm');
    if (!form) return;

    const placeRegions = {
        'Kufri':'Shimla','Mall Road':'Shimla','Narkanda':'Shimla',
        'Solang Valley':'Manali','Atal Tunnel':'Manali','Sissu':'Manali','Kasol & Manikaran':'Manali',
        'McLeod Ganj':'Dharamshala','Bhagsu Waterfall':'Dharamshala','Triund Trail':'Dharamshala',
        'Khajjiar':'Dalhousie',
        'Chitkul':'Kinnaur','Kalpa':'Kinnaur','Sangla':'Kinnaur',
        'Kaza':'Spiti','Key Monastery':'Spiti','Chandratal Lake':'Spiti'
    };
    const interestPlaces = {
        'Nature':['Kufri','Narkanda','Sissu','Bhagsu Waterfall','Khajjiar','Chitkul','Kalpa','Chandratal Lake'],
        'Adventure':['Solang Valley','Atal Tunnel','Triund Trail','Chandratal Lake'],
        'Photography':['Narkanda','Sissu','Khajjiar','Chitkul','Kalpa','Key Monastery','Chandratal Lake'],
        'Culture':['Mall Road','McLeod Ganj','Kaza','Key Monastery'],
        'Local cuisine':['Mall Road','Kasol & Manikaran','McLeod Ganj'],
        'Markets':['Mall Road','McLeod Ganj','Kaza'],
        'Hiking':['Triund Trail','Chandratal Lake','Narkanda'],
        'Spiritual':['Kasol & Manikaran','McLeod Ganj','Key Monastery'],
        'History':['Mall Road','McLeod Ganj','Key Monastery'],
        'Cafes':['Mall Road','Kasol & Manikaran','McLeod Ganj'],
        'Camping':['Chandratal Lake','Triund Trail'],
        'Relaxation':['Sissu','Khajjiar','Kalpa']
    };

    const destinations = form.querySelector('.destination-picks');
    const firstDestination = destinations?.querySelector('label');
    if (destinations && firstDestination && !form.querySelector('[name="all_himachal"]')) {
        const all = document.createElement('label');
        all.className = 'all-himachal-choice';
        all.innerHTML = '<input type="checkbox" name="all_himachal" value="1"><span><i class="fa-solid fa-mountain-sun"></i>All Himachal Tour</span>';
        destinations.prepend(all);
    }

    const styleSelect = form.querySelector('[name="travel_style"]');
    [...styleSelect?.options || []].forEach(option => {
        if (option.textContent.toLowerCase().includes('nature')) option.remove();
    });

    const accommodation = form.querySelector('[name="accommodation"]');
    if (accommodation && ![...accommodation.options].some(option => option.value === 'No accommodation required')) {
        const noStay = new Option('No accommodation required', 'No accommodation required');
        const camping = [...accommodation.options].find(option => option.value === 'Camping');
        accommodation.insertBefore(noStay, camping || null);
        if (camping) {
            camping.textContent = 'Coming soon — Camping';
            camping.disabled = true;
        }
    }

    const travelerRow = form.querySelector('.generator-row.three');
    if (travelerRow && !form.querySelector('[name="holiday_type"]')) {
        const wrapper = document.createElement('fieldset');
        wrapper.className = 'holiday-type-field';
        wrapper.innerHTML = `<legend>Tour / holiday type</legend><div class="holiday-type-picks">
            <label><input type="radio" name="holiday_type" value="weekend"><span><i class="fa-solid fa-calendar-week"></i>Weekend trip</span></label>
            <label><input type="radio" name="holiday_type" value="normal" checked><span><i class="fa-regular fa-calendar"></i>Normal-days trip</span></label>
            <label><input type="radio" name="holiday_type" value="special"><span><i class="fa-solid fa-gift"></i>Special occasion</span></label>
        </div><label class="occasion-name" hidden>Occasion<input name="occasion_name" placeholder="Birthday, anniversary, honeymoon…"></label>`;
        travelerRow.after(wrapper);
        wrapper.querySelectorAll('[name="holiday_type"]').forEach(input => input.addEventListener('change', () => {
            wrapper.querySelector('.occasion-name').hidden = input.value !== 'special' || !input.checked;
        }));
    }

    form.querySelectorAll('.place-picks label').forEach(label => {
        const input = label.querySelector('input');
        label.dataset.region = placeRegions[input.value] || '';
    });

    form.querySelectorAll('[data-place-group]').forEach(group => {
        const tray = document.createElement('div');
        tray.className = 'selected-place-tray';
        tray.dataset.selectedFor = group.dataset.placeGroup;
        tray.innerHTML = '<small>No places selected yet.</small>';
        group.before(tray);
    });

    const interestField = form.querySelector('.interest-picks')?.closest('fieldset');
    if (interestField) {
        const suggestions = document.createElement('div');
        suggestions.className = 'interest-suggestions';
        suggestions.innerHTML = '<small>Select interests to see suggested places.</small>';
        interestField.append(suggestions);
    }

    const allInput = form.querySelector('[name="all_himachal"]');
    const regionInputs = [...form.querySelectorAll('[name="destination"]')];
    allInput?.addEventListener('change', () => {
        regionInputs.forEach(input => input.checked = allInput.checked);
        updatePlaceVisibility();
    });
    regionInputs.forEach(input => input.addEventListener('change', () => {
        if (!input.checked && allInput) allInput.checked = false;
        if (allInput && regionInputs.every(item => item.checked)) allInput.checked = true;
        updatePlaceVisibility();
    }));

    form.querySelectorAll('[name="interests"]').forEach(input => input.addEventListener('change', updateSuggestions));
    form.querySelectorAll('[name="include_places"],[name="avoid_places"]').forEach(input => input.addEventListener('change', () => {
        if (input.checked) {
            const oppositeName = input.name === 'include_places' ? 'avoid_places' : 'include_places';
            const opposite = [...form.querySelectorAll(`[name="${oppositeName}"]`)].find(item => item.value === input.value);
            if (opposite) opposite.checked = false;
        }
        updateSelectedTrays();
        updateSuggestions();
    }));

    form.addEventListener('click', event => {
        const remove = event.target.closest('[data-remove-place]');
        const suggestion = event.target.closest('[data-suggest-place]');
        if (remove) {
            const input = [...form.querySelectorAll(`[name="${remove.dataset.group}_places"]`)].find(item => item.value === remove.dataset.removePlace);
            if (input) input.checked = false;
            updateSelectedTrays();
            updateSuggestions();
        }
        if (suggestion) {
            const input = [...form.querySelectorAll('[name="include_places"]')].find(item => item.value === suggestion.dataset.suggestPlace);
            if (input) input.checked = true;
            updateSelectedTrays();
            updateSuggestions();
        }
    });

    function selectedRegions() {
        return new Set(regionInputs.filter(input => input.checked).map(input => input.value));
    }

    function updatePlaceVisibility() {
        const regions = selectedRegions();
        form.querySelectorAll('.place-picks label').forEach(label => {
            const visible = allInput?.checked || regions.has(label.dataset.region);
            label.hidden = !visible;
            if (!visible) label.querySelector('input').checked = false;
        });
        updateSelectedTrays();
        updateSuggestions();
    }

    function updateSelectedTrays() {
        ['include','avoid'].forEach(groupName => {
            const tray = form.querySelector(`[data-selected-for="${groupName}"]`);
            const checked = [...form.querySelectorAll(`[name="${groupName}_places"]:checked`)];
            tray.innerHTML = checked.length
                ? checked.map(input => `<button type="button" data-group="${groupName}" data-remove-place="${escapeAttribute(input.value)}"><span>${escapeHtml(input.value)}</span><i class="fa-solid fa-xmark"></i></button>`).join('')
                : '<small>No places selected yet.</small>';
        });
    }

    function updateSuggestions() {
        const box = form.querySelector('.interest-suggestions');
        if (!box) return;
        const interests = [...form.querySelectorAll('[name="interests"]:checked')].map(input => input.value);
        const regions = selectedRegions();
        const already = new Set([...form.querySelectorAll('[name="include_places"]:checked,[name="avoid_places"]:checked')].map(input => input.value));
        const places = [...new Set(interests.flatMap(interest => interestPlaces[interest] || []))]
            .filter(place => (allInput?.checked || regions.has(placeRegions[place])) && !already.has(place))
            .slice(0, 8);
        box.innerHTML = places.length
            ? `<strong><i class="fa-solid fa-wand-magic-sparkles"></i> Suggested for your interests</strong><div>${places.map(place => `<button type="button" data-suggest-place="${escapeAttribute(place)}"><i class="fa-solid fa-plus"></i>${escapeHtml(place)}</button>`).join('')}</div>`
            : '<small>Select interests to see suggested places.</small>';
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[character]));
    }
    function escapeAttribute(value) { return escapeHtml(value); }

    updatePlaceVisibility();
})();
