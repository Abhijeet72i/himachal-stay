(function () {
    const previousFetch = window.fetch.bind(window);
    const packageRates = {
        manali: {
            label: 'Manali weekend trip',
            minimumDays: 3,
            rates: {'Sedan':12000,'Ertiga':16000,'Innova':18000,'Innova Crysta':18000,'Tempo Traveller':22000,'4x4 SUV':25000}
        },
        dharamshala: {
            label: 'Dharamshala weekend trip',
            minimumDays: 3,
            rates: {'Sedan':15000,'Ertiga':18000,'Innova':22000,'Innova Crysta':22000,'Tempo Traveller':26000}
        },
        chitkul: {
            label: 'Chitkul weekend trip',
            minimumDays: 3,
            rates: {'Sedan':18000,'Ertiga':22000,'Innova':26000,'Innova Crysta':26000,'Tempo Traveller':28000,'4x4 SUV':32000}
        }
    };
    const shimlaDaily = {'Sedan':2000,'Ertiga':3000,'Innova':5000,'Innova Crysta':5000,'Tempo Traveller':5500};

    window.fetch = async function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';
        if (!url.includes('api/itinerary.php')) return previousFetch(resource, options);

        const form = document.getElementById('itineraryGeneratorForm');
        const quote = currentQuote(form);
        const response = await previousFetch(resource, options);
        let json;
        try { json = await response.clone().json(); } catch { return response; }
        if (!json?.ok || !json.plan?.pricing?.breakdown) return response;

        const plan = json.plan;
        const line = plan.pricing.breakdown.find(item =>
            /private transport|self-arranged transport|sedan|ertiga|innova|tempo traveller|4x4 suv/i.test(String(item.label))
        );
        const amount = quote.transportEnabled ? quote.amount : 0;
        const label = quote.transportEnabled
            ? `${quote.vehicle} · ${quote.description}`
            : 'Self-arranged transport';
        if (line) {
            plan.pricing.total = Number(plan.pricing.total) - Number(line.amount || 0) + amount;
            line.label = label;
            line.amount = amount;
        } else {
            plan.pricing.breakdown.push({label, amount});
            plan.pricing.total = Number(plan.pricing.total) + amount;
        }

        const travellers = Math.max(1, Number(plan.travelers?.adults || 0) + Number(plan.travelers?.children || 0));
        const days = Math.max(1, Number(plan.duration) || 1);
        plan.pricing.total = Math.max(0, Math.round(Number(plan.pricing.total) / 100) * 100);
        plan.pricing.per_person = Math.round(plan.pricing.total / travellers / 100) * 100;
        plan.pricing.daily_average = Math.round(plan.pricing.total / days / 100) * 100;
        plan.vehicle_type = quote.vehicle;
        plan.vehicle_quote = {
            destination: quote.destination,
            amount,
            minimum_days: quote.minimumDays,
            price_on_request: quote.priceOnRequest
        };
        if (quote.priceOnRequest) {
            plan.disclaimer = `${plan.disclaimer || ''} ${quote.vehicle} pricing for ${quote.destination} is on request; ask our expert for the seasonal quote.`.trim();
        }
        window.HS_CURRENT_ITINERARY = plan;

        return new Response(JSON.stringify(json), {
            status: response.status,
            statusText: response.statusText,
            headers: {'Content-Type':'application/json; charset=utf-8'}
        });
    };

    function selectedContext(form) {
        const destinations = new Set([...form?.querySelectorAll('[name="destination"]:checked') || []].map(input => input.value));
        const includesChitkul = [...form?.querySelectorAll('[name="include_places"]:checked') || []].some(input => input.value === 'Chitkul');
        if (form?.querySelector('[name="all_himachal"]')?.checked || destinations.has('Kinnaur') || includesChitkul) return 'chitkul';
        if (destinations.has('Manali')) return 'manali';
        if (destinations.has('Dharamshala')) return 'dharamshala';
        return 'shimla';
    }

    function currentQuote(form) {
        const vehicle = form?.querySelector('[name="vehicle_type"]')?.value || 'Sedan';
        const duration = Math.max(1, Number(form?.querySelector('[name="duration"]')?.value) || 1);
        const transportEnabled = Boolean(form?.querySelector('[name="include_transport"]')?.checked) &&
            vehicle !== 'Self-arranged / no vehicle';
        const context = selectedContext(form);

        if (context === 'shimla') {
            const rate = shimlaDaily[vehicle];
            return {
                vehicle,
                destination: 'Shimla',
                minimumDays: 1,
                transportEnabled,
                priceOnRequest: rate === undefined,
                amount: rate === undefined ? 0 : rate * duration,
                description: rate === undefined
                    ? 'Shimla · price on request'
                    : `Shimla · ₹${rate.toLocaleString('en-IN')}/day × ${duration} day${duration === 1 ? '' : 's'}`
            };
        }

        const packageInfo = packageRates[context];
        const base = packageInfo.rates[vehicle];
        const billedDays = Math.max(packageInfo.minimumDays, duration);
        const amount = base === undefined ? 0 : (
            billedDays === packageInfo.minimumDays
                ? base
                : Math.round((base / packageInfo.minimumDays) * billedDays / 100) * 100
        );
        return {
            vehicle,
            destination: packageInfo.label.replace(' weekend trip', ''),
            minimumDays: packageInfo.minimumDays,
            transportEnabled,
            priceOnRequest: base === undefined,
            amount,
            description: base === undefined
                ? `${packageInfo.label} · price on request`
                : billedDays === packageInfo.minimumDays
                    ? `${packageInfo.label} · minimum ${packageInfo.minimumDays}-day package`
                    : `${packageInfo.label} · ${billedDays}-day seasonal estimate`
        };
    }

    window.HS_DESTINATION_VEHICLE_QUOTE = currentQuote;
})();

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('itineraryGeneratorForm');
    const vehicle = form?.querySelector('[name="vehicle_type"]');
    if (!form || !vehicle) return;
    const price = form.querySelector('[data-vehicle-price]');

    const refresh = () => {
        const quote = window.HS_DESTINATION_VEHICLE_QUOTE(form);
        const context = quote.destination;
        [...vehicle.options].forEach(option => {
            if (option.value === 'Self-arranged / no vehicle') {
                option.textContent = option.value;
                return;
            }
            const original = vehicle.value;
            vehicle.value = option.value;
            const optionQuote = window.HS_DESTINATION_VEHICLE_QUOTE(form);
            vehicle.value = original;
            option.textContent = optionQuote.priceOnRequest
                ? `${option.value} — Price on request`
                : `${option.value} — ₹${optionQuote.amount.toLocaleString('en-IN')}${optionQuote.minimumDays === 3 ? ' / min. 3-day trip' : ` / ${Math.max(1, Number(form.duration?.value) || 1)} day trip`}`;
        });
        if (price) {
            price.textContent = quote.priceOnRequest
                ? `${context}: price on request · ask our expert`
                : `${context}: ₹${quote.amount.toLocaleString('en-IN')} · ${quote.minimumDays === 3 ? 'minimum 3-day weekend trip' : 'destination estimate'}`;
        }
    };

    form.addEventListener('change', event => {
        if (event.target.matches('[name="destination"],[name="all_himachal"],[name="include_places"],[name="vehicle_type"],[name="duration"]')) {
            setTimeout(refresh, 0);
        }
    });
    form.querySelector('[name="duration"]')?.addEventListener('input', refresh);
    refresh();
});
