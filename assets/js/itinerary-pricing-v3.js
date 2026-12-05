(function () {
    const previousFetch = window.fetch.bind(window);
    const placeAdjustments = {
        'Kufri': 300,
        'Narkanda': 800,
        'Solang Valley': 500,
        'Atal Tunnel': 700,
        'Sissu': 700,
        'Kasol & Manikaran': 1200,
        'Triund Trail': 1100,
        'Khajjiar': 700,
        'Chitkul': 1500,
        'Kalpa': 1200,
        'Sangla': 1200,
        'Kaza': 2200,
        'Key Monastery': 700,
        'Chandratal Lake': 2500
    };

    window.fetch = async function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';
        if (!url.includes('api/itinerary.php') || !options.body) return previousFetch(resource, options);
        let request;
        try { request = JSON.parse(options.body); } catch { return previousFetch(resource, options); }
        const response = await previousFetch(resource, options);
        let data;
        try { data = await response.clone().json(); } catch { return response; }
        if (!data?.ok || !data.plan) return response;

        const selected = [...new Set(request.include_places || [])];
        const adjustment = selected.reduce((total, place) => total + (placeAdjustments[place] || 0), 0);
        if (adjustment > 0) {
            const pricing = data.plan.pricing;
            const planningIndex = pricing.breakdown.findIndex(item => String(item.label).includes('Planning'));
            const line = { label: `Selected-place route adjustments (${selected.length})`, amount: adjustment };
            if (planningIndex >= 0) pricing.breakdown.splice(planningIndex, 0, line);
            else pricing.breakdown.push(line);
            pricing.total = Number(pricing.total) + adjustment;
            const travelers = Math.max(1, Number(data.plan.travelers.adults) + Number(data.plan.travelers.children));
            pricing.per_person = Math.round(pricing.total / travelers / 100) * 100;
            pricing.daily_average = Math.round(pricing.total / Math.max(1, data.plan.duration) / 100) * 100;
            if (Number(pricing.budget_total) > 0) {
                pricing.budget_status = pricing.total <= Number(pricing.budget_total)
                    ? 'This estimate is within your selected budget.'
                    : 'This estimate is above your selected budget; remove distant places, use shared transport, or choose a lower stay category.';
            }
        }

        return new Response(JSON.stringify(data), {
            status: response.status,
            statusText: response.statusText,
            headers: { 'Content-Type': 'application/json; charset=utf-8' }
        });
    };
})();
