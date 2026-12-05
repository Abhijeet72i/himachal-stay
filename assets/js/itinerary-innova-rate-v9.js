(function () {
    const previousFetch = window.fetch.bind(window);

    window.fetch = async function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';
        if (!url.includes('api/itinerary.php')) return previousFetch(resource, options);

        const form = document.getElementById('itineraryGeneratorForm');
        const selectedVehicle = form?.querySelector('[name="vehicle_type"]')?.value || '';
        const transportEnabled = Boolean(form?.querySelector('[name="include_transport"]')?.checked);
        const response = await previousFetch(resource, options);
        if (selectedVehicle !== 'Innova' || !transportEnabled) return response;

        let json;
        try { json = await response.clone().json(); } catch { return response; }
        if (!json?.ok || !json.plan?.pricing?.breakdown) return response;

        const plan = json.plan;
        const days = Math.max(1, Number(plan.duration) || 1);
        const line = plan.pricing.breakdown.find(item => /innova|private transport|self-arranged transport/i.test(String(item.label)));
        const amount = 5000 * days;
        if (line) {
            plan.pricing.total = Number(plan.pricing.total) - Number(line.amount || 0) + amount;
            line.label = `Innova (${days} days) · seasonal estimate`;
            line.amount = amount;
        } else {
            plan.pricing.breakdown.push({label:`Innova (${days} days) · seasonal estimate`, amount});
            plan.pricing.total = Number(plan.pricing.total) + amount;
        }
        const travellers = Math.max(1, Number(plan.travelers.adults) + Number(plan.travelers.children));
        plan.pricing.total = Math.max(0, Math.round(Number(plan.pricing.total) / 100) * 100);
        plan.pricing.per_person = Math.round(plan.pricing.total / travellers / 100) * 100;
        plan.pricing.daily_average = Math.round(plan.pricing.total / days / 100) * 100;
        plan.vehicle_type = 'Innova';
        window.HS_CURRENT_ITINERARY = plan;

        return new Response(JSON.stringify(json), {
            status: response.status,
            statusText: response.statusText,
            headers: {'Content-Type':'application/json; charset=utf-8'}
        });
    };
})();
