(function () {
    const previousFetch = window.fetch.bind(window);
    const stayRates = {
        'Comfort hotel': 1800,
        'Budget hotel': 1000,
        'Luxury hotel': 2500,
        'Guest House': 800,
        'No accommodation required': 0
    };
    const vehicleRates = {
        'Sedan': 2000,
        'Ertiga': 3500,
        'Innova Crysta': 5000,
        'Tempo Traveller': 6000,
        '4x4 SUV': 7500,
        'Self-arranged / no vehicle': 0
    };

    window.fetch = async function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';
        if (!url.includes('api/itinerary.php')) return previousFetch(resource, options);
        const form = document.getElementById('itineraryGeneratorForm');
        const selectedStay = form?.querySelector('[name="accommodation"]')?.value || 'Comfort hotel';
        const selectedVehicle = form?.querySelector('[name="vehicle_type"]')?.value || 'Sedan';
        const transportEnabled = form?.querySelector('[name="include_transport"]')?.checked && selectedVehicle !== 'Self-arranged / no vehicle';

        const response = await previousFetch(resource, options);
        let json;
        try { json = await response.clone().json(); } catch { return response; }
        if (!json?.ok || !json.plan) return response;

        const plan = json.plan;
        const days = Number(plan.duration) || 1;
        const nights = Math.max(0, days - 1);
        const travelers = Math.max(1, Number(plan.travelers.adults) + Number(plan.travelers.children));
        const rooms = Math.max(1, Math.ceil(travelers / 2));
        const stayAmount = (stayRates[selectedStay] || 0) * rooms * nights;
        const vehicleAmount = transportEnabled ? (vehicleRates[selectedVehicle] || 0) * days : 0;

        replaceCost(plan, line => {
            const label = String(line.label).toLowerCase();
            return label.startsWith('accommodation') || label.startsWith('standard rooms') || label.includes('no accommodation');
        }, {
            label: selectedStay === 'No accommodation required'
                ? 'No accommodation required'
                : `${selectedStay} (${nights} nights, ${rooms} room${rooms === 1 ? '' : 's'}) · seasonal estimate`,
            amount: stayAmount
        });

        replaceCost(plan, line => {
            const label = String(line.label).toLowerCase();
            return label.includes('private transport') || label.includes('self-arranged transport') ||
                ['sedan','ertiga','innova','tempo','4x4'].some(vehicle => label.includes(vehicle));
        }, {
            label: transportEnabled
                ? `${selectedVehicle} (${days} days) · seasonal estimate`
                : 'Self-arranged transport',
            amount: vehicleAmount
        });

        plan.accommodation = selectedStay;
        plan.vehicle_type = selectedVehicle;
        plan.transport = Boolean(transportEnabled);
        plan.days.forEach(day => {
            if (!String(day.stay).toLowerCase().includes('checkout')) {
                day.stay = selectedStay === 'No accommodation required'
                    ? 'Stay arranged by traveller'
                    : `${selectedStay} in ${day.region}`;
            }
        });
        plan.pricing.total = Math.max(0, Math.round(Number(plan.pricing.total) / 100) * 100);
        plan.pricing.per_person = Math.round(plan.pricing.total / travelers / 100) * 100;
        plan.pricing.daily_average = Math.round(plan.pricing.total / days / 100) * 100;
        const budget = Number(plan.pricing.budget_total || 0);
        if (budget > 0) {
            plan.pricing.budget_status = plan.pricing.total <= budget
                ? 'This seasonal estimate is within your selected budget.'
                : 'This seasonal estimate is above your selected budget; adjust stay, vehicle or route choices.';
        }
        plan.disclaimer = 'Accommodation and vehicle rates are seasonal starting estimates. Final price depends on dates, availability, room configuration, road conditions and confirmed inclusions.';
        window.HS_CURRENT_ITINERARY = plan;

        return new Response(JSON.stringify(json), {
            status: response.status,
            statusText: response.statusText,
            headers: {'Content-Type':'application/json; charset=utf-8'}
        });
    };

    function replaceCost(plan, predicate, replacement) {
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
})();

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('itineraryGeneratorForm');
    if (!form) return;
    const accommodation = form.querySelector('[name="accommodation"]');
    if (accommodation) {
        accommodation.innerHTML = `
            <option value="Comfort hotel">Comfort hotel — ₹1,800/room/day</option>
            <option value="Budget hotel">Budget hotel — ₹1,000/room/day</option>
            <option value="Luxury hotel">Luxury hotel — ₹2,500/room/day</option>
            <option value="Guest House">Guest House — ₹800/room/day</option>
            <option value="No accommodation required">No accommodation required</option>
            <option value="Hostel" disabled>Coming soon — Hostel</option>
            <option value="Camping" disabled>Coming soon — Camping</option>`;
        accommodation.value = 'Comfort hotel';
        const note = form.querySelector('.room-price-note');
        if (note) note.textContent = 'Seasonal starting rates per room/day: Comfort ₹1,800 · Budget ₹1,000 · Luxury ₹2,500 · Guest House ₹800. Family/group room charges depend on room configuration.';
    }

    const vehicle = form.querySelector('[name="vehicle_type"]');
    if (vehicle) {
        vehicle.innerHTML = `
            <option>Sedan</option>
            <option>Ertiga</option>
            <option>Innova Crysta</option>
            <option>Tempo Traveller</option>
            <option>4x4 SUV</option>
            <option>Self-arranged / no vehicle</option>`;
        const rateText = form.querySelector('[data-vehicle-price]');
        const rates = {'Sedan':2000,'Ertiga':3500,'Innova Crysta':5000,'Tempo Traveller':6000,'4x4 SUV':7500,'Self-arranged / no vehicle':0};
        const update = () => {
            rateText.textContent = rates[vehicle.value]
                ? `₹${rates[vehicle.value].toLocaleString('en-IN')}/day · varies by season`
                : 'No vehicle charge';
        };
        vehicle.addEventListener('change', update);
        update();
    }
});
