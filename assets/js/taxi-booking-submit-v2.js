(function () {
    const nativeFetch = window.fetch.bind(window);
    window.fetch = function (resource, options = {}) {
        const url = typeof resource === 'string' ? resource : resource?.url || '';
        if (url !== '/api/lead.php' || !options.body) return nativeFetch(resource, options);
        try {
            const payload = JSON.parse(options.body);
            if (payload?.source === 'taxi-booking-system' && payload?.service === 'Taxi') {
                return nativeFetch('/api/taxi-booking-v2.php', options);
            }
        } catch {}
        return nativeFetch(resource, options);
    };
})();
