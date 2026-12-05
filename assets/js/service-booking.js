document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('onlineServiceForm');
    if (!form) return;
    const status = form.querySelector('.online-form-status');
    const submit = form.querySelector('[type=submit]');
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const raw = Object.fromEntries(new FormData(form).entries());
        const standard = ['name','email','phone','source','service','destination','travel_date','message','website'];
        const details = {};
        Object.entries(raw).forEach(([key,value]) => {
            if (!standard.includes(key)) details[key] = value;
        });
        const payload = {};
        standard.forEach((key) => { if (raw[key] !== undefined) payload[key] = raw[key]; });
        payload.details = details;
        payload.page = location.href;
        status.textContent = 'Submitting your request…';
        status.className = 'online-form-status';
        submit.disabled = true;
        try {
            const response = await fetch('api/lead.php', {
                method: 'POST',
                headers: {'Content-Type':'application/json','Accept':'application/json'},
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (!response.ok || !result.ok) throw new Error(result.message || 'Unable to submit your request.');
            status.textContent = `${result.message} Reference: Lead #${result.lead_id}`;
            status.className = 'online-form-status success';
            form.reset();
        } catch (error) {
            status.textContent = error.message || 'Something went wrong. Please call us.';
            status.className = 'online-form-status error';
        } finally {
            submit.disabled = false;
        }
    });
});
