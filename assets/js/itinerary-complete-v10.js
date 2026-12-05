(function () {
    const previousFetch = window.fetch.bind(window);
    const vehicleRates = {
        'Sedan': 2000,
        'Ertiga': 3500,
        'Innova': 5000,
        'Innova Crysta': 5000,
        'Tempo Traveller': 6000,
        '4x4 SUV': 7500,
        'Self-arranged / no vehicle': 0
    };

    window.fetch = async function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';

        if (url.includes('api/email-itinerary.php') && typeof options.body === 'string') {
            try {
                const payload = JSON.parse(options.body);
                payload.phone = document.querySelector('#itineraryContactForm [name="phone"]')?.value?.trim() || '';
                options = {...options, body: JSON.stringify(payload)};
            } catch {}
            return previousFetch(resource, options);
        }

        if (!url.includes('api/itinerary.php')) {
            return previousFetch(resource, options);
        }

        const form = document.getElementById('itineraryGeneratorForm');
        const selectedVehicle = form?.querySelector('[name="vehicle_type"]')?.value || 'Sedan';
        const transportEnabled = Boolean(form?.querySelector('[name="include_transport"]')?.checked) &&
            selectedVehicle !== 'Self-arranged / no vehicle';
        const avoidedPlaces = new Set(
            [...form?.querySelectorAll('[name="avoid_places"]:checked') || []].map(input => input.value.toLowerCase())
        );
        const shimlaSelected = Boolean(
            form?.querySelector('[name="all_himachal"]')?.checked ||
            [...form?.querySelectorAll('[name="destination"]:checked') || []].some(input => input.value === 'Shimla')
        );

        const response = await previousFetch(resource, options);
        let json;
        try { json = await response.clone().json(); } catch { return response; }
        if (!json?.ok || !json.plan) return response;

        const plan = json.plan;
        applyExactVehiclePrice(plan, selectedVehicle, transportEnabled);
        if (shimlaSelected) applyShimlaPlan(plan, avoidedPlaces);
        window.HS_CURRENT_ITINERARY = plan;

        return new Response(JSON.stringify(json), {
            status: response.status,
            statusText: response.statusText,
            headers: {'Content-Type':'application/json; charset=utf-8'}
        });
    };

    function applyExactVehiclePrice(plan, selectedVehicle, transportEnabled) {
        const days = Math.max(1, Number(plan.duration) || 1);
        const amount = transportEnabled ? (vehicleRates[selectedVehicle] || 0) * days : 0;
        const breakdown = plan.pricing?.breakdown;
        if (!Array.isArray(breakdown)) return;
        const line = breakdown.find(item =>
            /private transport|self-arranged transport|sedan|ertiga|innova|tempo traveller|4x4 suv/i.test(String(item.label))
        );
        const replacementLabel = transportEnabled
            ? `${selectedVehicle} (${days} days) · seasonal estimate`
            : 'Self-arranged transport';
        if (line) {
            plan.pricing.total = Number(plan.pricing.total) - Number(line.amount || 0) + amount;
            line.label = replacementLabel;
            line.amount = amount;
        } else {
            breakdown.push({label:replacementLabel, amount});
            plan.pricing.total = Number(plan.pricing.total) + amount;
        }
        const travellers = Math.max(1, Number(plan.travelers?.adults || 0) + Number(plan.travelers?.children || 0));
        plan.pricing.total = Math.max(0, Math.round(Number(plan.pricing.total) / 100) * 100);
        plan.pricing.per_person = Math.round(plan.pricing.total / travellers / 100) * 100;
        plan.pricing.daily_average = Math.round(plan.pricing.total / days / 100) * 100;
        plan.vehicle_type = selectedVehicle;
        plan.transport = transportEnabled;
    }

    function applyShimlaPlan(plan, avoided) {
        if (!Array.isArray(plan.days)) return;
        const requestedDays = [
            {
                title: 'Shimla arrival and nearby highlights',
                activities: [
                    activity('Arrival', 'Shimla arrival', 'Arrive in Shimla, check in and take time to settle before local sightseeing.'),
                    activity('3:00 PM', 'Mall Road', 'Enjoy a relaxed walk through Shimla’s pedestrian shopping and café district.'),
                    activity('4:30 PM', 'The Ridge', 'Explore the open promenade and surrounding mountain viewpoints.'),
                    activity('5:30 PM', 'Christ Church', 'Visit Shimla’s landmark neo-Gothic church beside The Ridge.'),
                    activity('Evening', 'Nearby viewpoints', 'Pause for scenic photographs and sunset views around central Shimla.')
                ]
            },
            {
                title: 'Shimla Local Sightseeing',
                activities: [
                    activity('9:00 AM', 'Kufri', 'Morning excursion to Kufri with seasonal mountain views and optional activities.'),
                    activity('11:00 AM', 'Green Valley', 'Scenic photo stop overlooking the forested valley.'),
                    activity('12:30 PM', 'Naldehra', 'Visit the peaceful cedar surroundings and panoramic viewpoints.'),
                    activity('2:30 PM', 'Mashobra', 'Drive through orchards and forest landscapes with scenic photo stops.'),
                    activity('4:30 PM', 'Jakhoo Temple', 'Visit the hilltop temple and enjoy wide views over Shimla.')
                ]
            },
            {
                title: 'Narkanda and Chail',
                activities: [
                    activity('8:00 AM', 'Narkanda', 'Scenic drive through apple country to Narkanda and its high-mountain viewpoints.'),
                    activity('2:00 PM', 'Chail', 'Explore Chail’s pine forests, palace-era heritage and peaceful hill atmosphere.')
                ]
            }
        ];

        requestedDays.forEach((requested, index) => {
            const day = plan.days[index];
            if (!day) return;
            day.region = 'Shimla';
            day.title = requested.title;
            day.activities = requested.activities.filter(item => !avoided.has(item.title.toLowerCase()));
            if (!day.activities.length) {
                day.activities = [activity('Flexible', 'Custom Shimla day', 'All standard stops were excluded. A trip expert will suggest suitable alternatives.')];
            }
        });
    }

    function activity(time, title, description) {
        return {time, title, description, type:'Sightseeing'};
    }
})();

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('itineraryGeneratorForm');
    if (!form) return;

    const vehicle = form.querySelector('[name="vehicle_type"]');
    const price = form.querySelector('[data-vehicle-price]');
    if (vehicle) {
        const current = vehicle.value || 'Sedan';
        vehicle.innerHTML = `
            <option value="Sedan">Sedan — ₹2,000/day</option>
            <option value="Ertiga">Ertiga — ₹3,500/day</option>
            <option value="Innova">Innova — ₹5,000/day</option>
            <option value="Innova Crysta">Innova Crysta — ₹5,000/day</option>
            <option value="Tempo Traveller">Tempo Traveller — ₹6,000/day</option>
            <option value="4x4 SUV">4x4 SUV — ₹7,500/day</option>
            <option value="Self-arranged / no vehicle">Self-arranged / no vehicle</option>`;
        vehicle.value = [...vehicle.options].some(option => option.value === current) ? current : 'Sedan';
        const updatePrice = () => {
            const rates = {'Sedan':2000,'Ertiga':3500,'Innova':5000,'Innova Crysta':5000,'Tempo Traveller':6000,'4x4 SUV':7500};
            if (price) {
                price.textContent = rates[vehicle.value]
                    ? `₹${rates[vehicle.value].toLocaleString('en-IN')}/day · seasonal estimate`
                    : 'No vehicle charge';
            }
        };
        vehicle.addEventListener('change', () => setTimeout(updatePrice, 0));
        updatePrice();
    }

    const avoidGroup = form.querySelector('[data-place-group="avoid"]');
    if (avoidGroup) {
        const note = document.createElement('p');
        note.className = 'avoid-place-note';
        note.innerHTML = '<i class="fa-solid fa-circle-minus"></i> Select any place you do not want in your itinerary. Every selected place can be removed again using the × button.';
        avoidGroup.before(note);
        const reveal = () => avoidGroup.querySelectorAll('[data-location-group]').forEach(group => group.hidden = false);
        reveal();
        form.addEventListener('change', event => {
            if (event.target.matches('[name="destination"],[name="all_himachal"]')) setTimeout(reveal, 0);
        });
    }

    const modalCopy = document.querySelector('#itineraryContactModal [data-modal-copy]');
    document.addEventListener('click', event => {
        if (!event.target.closest('[data-itinerary-email]')) return;
        setTimeout(() => {
            if (modalCopy) modalCopy.textContent = 'Enter your details and we will email the complete branded itinerary, including the day plan and price breakdown. Your request will also appear in our admin panel.';
        }, 0);
    }, true);
});
