(function () {
    const previousFetch = window.fetch.bind(window);
    window.fetch = async function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';
        if (!url.includes('api/itinerary.php')) return previousFetch(resource, options);
        const response = await previousFetch(resource, options);
        let json;
        try { json = await response.clone().json(); } catch { return response; }
        if (!json?.ok || !json.plan?.days?.length) return response;

        const plan = json.plan;
        const first = plan.days[0];
        const preferred = {
            'Shimla':['The Ridge','Mall Road','Kali Bari Temple','Jakhoo Temple'],
            'Manali':['Hadimba Temple','Old Manali','Vashisht Hot Springs'],
            'Dharamshala':['Tsuglagkhang Complex','St. John in the Wilderness','Naddi Viewpoint'],
            'Kinnaur':['Sangla Valley','Kamru Fort'],
            'Spiti':['Kaza','Key Monastery']
        }[first.region] || [];
        const arrival = first.activities.filter(item => ['Transfer','Arrival'].includes(item.type));
        const local = preferred.map(name => first.activities.find(item => item.title === name)).filter(Boolean);
        const selected = first.activities.filter(item => item.type === 'Must visit' && !local.includes(item));
        const fallback = first.activities.filter(item => !arrival.includes(item) && !local.includes(item) && !selected.includes(item));
        first.activities = [...arrival, ...local, ...selected, ...fallback].slice(0, Math.max(4, arrival.length + local.length));
        window.HS_CURRENT_ITINERARY = plan;

        return new Response(JSON.stringify(json), {
            status: response.status,
            statusText: response.statusText,
            headers: { 'Content-Type': 'application/json; charset=utf-8' }
        });
    };
})();

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('itineraryGeneratorForm');
    if (!form) return;

    form.querySelectorAll('[data-activity-region]').forEach(group => {
        const region = group.dataset.activityRegion;
        group.querySelectorAll('[name="optional_activities"]').forEach(input => {
            const original = input.value;
            input.value = `${region} — ${original}`;
            window.HS_ITINERARY_PLACE_REGIONS[input.value] = region;
        });
    });

    form.addEventListener('change', event => {
        const input = event.target;
        if (!input.matches('[name="include_places"],[name="avoid_places"]')) return;
        event.stopImmediatePropagation();
        if (input.checked) {
            const oppositeName = input.name === 'include_places' ? 'avoid_places' : 'include_places';
            const opposite = [...form.querySelectorAll(`[name="${oppositeName}"]`)].find(item => item.value === input.value);
            if (opposite?.checked) opposite.checked = false;
        }
        updateTray('include');
        updateTray('avoid');
        form.querySelectorAll('[data-suggest-v4]').forEach(button => {
            const used = form.querySelector(`[name="include_places"][value="${CSS.escape(button.dataset.suggestV4)}"]:checked,[name="avoid_places"][value="${CSS.escape(button.dataset.suggestV4)}"]:checked`);
            button.hidden = Boolean(used);
        });
    }, true);

    function updateTray(group) {
        const tray = form.querySelector(`[data-selected-for="${group}"]`);
        if (!tray) return;
        const selected = [...form.querySelectorAll(`[name="${group}_places"]:checked`)];
        tray.replaceChildren();
        if (!selected.length) {
            const empty = document.createElement('small');
            empty.textContent = 'No places selected yet.';
            tray.append(empty);
            return;
        }
        selected.forEach(input => {
            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.group = group;
            button.dataset.removeV4 = input.value;
            button.innerHTML = `<span></span><i class="fa-solid fa-xmark"></i>`;
            button.querySelector('span').textContent = input.value;
            tray.append(button);
        });
    }
});
