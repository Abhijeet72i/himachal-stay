document.addEventListener('DOMContentLoaded', () => {
    const postLead = async (payload, form, button) => {
        let status = form.querySelector('.universal-lead-status');
        if (!status) {
            status = document.createElement('div');
            status.className = 'universal-lead-status';
            button.before(status);
        }
        status.textContent = 'Sending your request…';
        button.disabled = true;
        try {
            const response = await fetch('/api/lead.php', {
                method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},
                body:JSON.stringify({...payload,page:location.href})
            });
            const result = await response.json();
            if (!response.ok || !result.ok) throw new Error(result.message || 'Unable to submit.');
            status.textContent = `${result.message} A thank-you email is on its way.`;
            status.className = 'universal-lead-status success';
            form.reset();
        } catch (error) {
            status.textContent = error.message || 'Unable to submit. Please WhatsApp us.';
            status.className = 'universal-lead-status error';
        } finally { button.disabled = false; }
    };

    document.querySelectorAll('.contact-form-card').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const data=Object.fromEntries(new FormData(form).entries());
            postLead({name:data.name,email:data.email,phone:data.phone,destination:data.destination,
                message:data.message,source:'contact-page',service:'Contact enquiry'},form,form.querySelector('[type=submit]'));
        });
    });
    document.querySelectorAll('.about-contact-cta form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const value=(label)=>form.querySelector(`[aria-label="${label}"]`)?.value||'';
            postLead({name:value('Name'),email:value('Email'),phone:value('Phone'),source:'about-page',
                service:value('Service')||'General enquiry',message:'Callback requested from the About page.'},form,form.querySelector('[type=submit]'));
        });
    });
});
