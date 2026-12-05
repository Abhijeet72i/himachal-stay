document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.tour-detail-wrap');
    const heroTitle = document.querySelector('.tour-hero h1');
    if (!page || !heroTitle) return;
    const tourTitle = heroTitle.textContent.trim();
    const tourSlug = new URLSearchParams(location.search).get('tour') || slugify(tourTitle);
    const tourPrice = document.querySelector('.booking-box h3')?.textContent.replace(/\s+/g,' ').trim() || '';
    const duration = document.querySelector('.tour-hero span')?.textContent.trim() || '';
    const route = document.querySelector('.route-title strong')?.textContent.trim() || tourTitle.split(' ')[0];
    const minimumDate = iso(addDays(new Date(), 1));

    const actionModal = document.createElement('div');
    actionModal.className = 'tour-action-modal';
    actionModal.innerHTML = `
        <section role="dialog" aria-modal="true" aria-labelledby="tourActionTitle">
            <button type="button" class="tour-modal-close" aria-label="Close">×</button>
            <div class="tour-modal-icon">✦</div>
            <h2 id="tourActionTitle">Check tour availability</h2>
            <p data-tour-modal-copy>Select a future travel date and share your details. Our Himachal team will confirm availability.</p>
            <div class="tour-modal-summary"></div>
            <form>
                <input type="hidden" name="website" tabindex="-1" autocomplete="off">
                <input type="hidden" name="request_type" value="availability">
                <div class="tour-form-row"><label>Full name *<input name="name" required autocomplete="name"></label><label>Phone / WhatsApp *<input name="phone" required autocomplete="tel"></label></div>
                <div class="tour-form-row"><label>Email address<input type="email" name="email" autocomplete="email"></label><label>Travel date *<input type="date" name="travel_date" min="${minimumDate}" required></label></div>
                <div class="tour-form-row"><label>Travellers *<input type="number" name="guests" min="1" max="50" value="2" required></label><label>Pickup city<input name="pickup" placeholder="Delhi / Chandigarh / Shimla"></label></div>
                <label>Message<textarea name="message" rows="3" placeholder="Hotel category, children, meals, vehicle or special request…"></textarea></label>
                <label class="tour-form-consent"><input type="checkbox" required><span>I agree to be contacted about this tour request.</span></label>
                <div class="tour-form-status" aria-live="polite"></div>
                <button type="submit">Book my tour &amp; package <span>→</span></button>
            </form>
        </section>`;
    document.body.append(actionModal);
    const actionForm = actionModal.querySelector('form');
    actionForm.elements.travel_date.value = minimumDate;
    const availability = document.querySelector('.booking-box > a:not(.outline)');
    const enquiry = document.querySelector('.booking-box > a.outline');
    availability?.setAttribute('href','#check-availability');
    enquiry?.setAttribute('href','#submit-enquiry');
    availability?.addEventListener('click', event => {event.preventDefault();openAction('availability');});
    enquiry?.addEventListener('click', event => {event.preventDefault();openAction('enquiry');});

    function openAction(mode) {
        actionForm.reset();
        actionForm.elements.request_type.value = mode;
        actionForm.elements.travel_date.value = minimumDate;
        actionModal.querySelector('h2').textContent = mode === 'enquiry' ? 'Submit a tour enquiry' : 'Check availability & book';
        actionModal.querySelector('[data-tour-modal-copy]').textContent = mode === 'enquiry'
            ? 'Tell us what you need. Your enquiry will reach our email, admin booking dashboard, HubSpot and Google Sheets.'
            : 'Choose a future date to check availability and request this package. Our team will confirm the hotel, vehicle and final price.';
        actionModal.querySelector('[type="submit"]').innerHTML = mode === 'enquiry'
            ? 'Send tour enquiry <span>→</span>'
            : 'Book my tour &amp; package <span>→</span>';
        actionModal.querySelector('.tour-modal-summary').innerHTML = `<span>${escapeHtml(tourTitle)}</span><span>${escapeHtml(duration)}</span><span>${escapeHtml(tourPrice)}</span>`;
        actionModal.querySelector('.tour-form-status').textContent = '';
        actionModal.classList.add('open');
        document.body.classList.add('tour-modal-open');
        setTimeout(() => actionForm.elements.name.focus(), 60);
    }
    const closeAction = () => {actionModal.classList.remove('open');document.body.classList.remove('tour-modal-open');};
    actionModal.querySelector('.tour-modal-close').addEventListener('click', closeAction);
    actionModal.addEventListener('click', event => {if(event.target===actionModal)closeAction();});
    document.addEventListener('keydown', event => {if(event.key==='Escape')closeAction();});
    actionForm.addEventListener('submit', async event => {
        event.preventDefault();
        const values = Object.fromEntries(new FormData(actionForm).entries());
        const status = actionModal.querySelector('.tour-form-status');
        const submit = actionForm.querySelector('[type=submit]');
        submit.disabled = true;
        status.textContent = 'Saving your request and notifying our travel team…';
        const payload = {
            name:values.name,email:values.email,phone:values.phone,website:values.website,
            source:`tour-detail-${values.request_type}`,
            service:'Tour booking',
            destination:route,
            travel_date:values.travel_date,
            message:`${values.request_type === 'enquiry' ? 'Tour enquiry' : 'Availability / booking request'} for ${tourTitle}. ${values.message || ''}`.trim(),
            details:{tour_type:tourTitle,tour_slug:tourSlug,duration,package_price:tourPrice,guests:values.guests,pickup:values.pickup,request_type:values.request_type},
            page:location.href
        };
        try {
            const response = await fetch('/api/lead.php',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(payload)});
            const data = await response.json();
            if(!response.ok||!data.ok)throw new Error(data.message||'Unable to save your request.');
            status.className='tour-form-status success';
            status.textContent=`Request saved successfully. Reference: #${data.lead_id}. We will contact you shortly.`;
            submit.textContent='Request sent ✓';
        } catch(error) {
            status.className='tour-form-status error';
            status.textContent=error.message||'Unable to submit. Please call or WhatsApp +91 9816075319.';
            submit.disabled=false;
        }
    });

    setupReviews();
    enhanceRelatedPackages();

    function setupReviews() {
        const reviewSection = [...document.querySelectorAll('.tour-block')].find(section => section.querySelector('h2')?.textContent.includes('Customer Review'));
        const writeButton = reviewSection?.querySelector('.rating-box button');
        if (!reviewSection || !writeButton) return;
        const reviewModal = document.createElement('div');
        reviewModal.className='tour-review-modal';
        reviewModal.innerHTML=`<section role="dialog" aria-modal="true" aria-labelledby="reviewModalTitle"><button type="button" class="tour-modal-close" aria-label="Close">×</button><div class="tour-modal-icon">★</div><h2 id="reviewModalTitle">Review ${escapeHtml(tourTitle)}</h2><p>Your review will appear after admin approval.</p><form><input type="hidden" name="website" tabindex="-1"><div class="tour-form-row"><label>Your name *<input name="name" required></label><label>Email<input type="email" name="email"></label></div>${['overall','transport','food','hospitality','destination'].map(field=>`<label>${capitalize(field)} rating *<select name="${field}_rating" required><option value="">Select rating</option><option value="5">★★★★★ Excellent</option><option value="4">★★★★☆ Very good</option><option value="3">★★★☆☆ Good</option><option value="2">★★☆☆☆ Fair</option><option value="1">★☆☆☆☆ Poor</option></select></label>`).join('')}<label>Your review *<textarea name="review" minlength="10" rows="4" required placeholder="Tell other travellers about your experience…"></textarea></label><div class="tour-form-status" aria-live="polite"></div><button type="submit">Submit review for approval <span>→</span></button></form></section>`;
        document.body.append(reviewModal);
        writeButton.type='button';
        writeButton.addEventListener('click',()=>{reviewModal.classList.add('open');document.body.classList.add('tour-modal-open');});
        const close=()=>{reviewModal.classList.remove('open');document.body.classList.remove('tour-modal-open');};
        reviewModal.querySelector('.tour-modal-close').addEventListener('click',close);
        reviewModal.addEventListener('click',event=>{if(event.target===reviewModal)close();});
        reviewModal.querySelector('form').addEventListener('submit',async event=>{
            event.preventDefault();const form=event.currentTarget,values=Object.fromEntries(new FormData(form).entries()),status=form.querySelector('.tour-form-status'),submit=form.querySelector('[type=submit]');
            submit.disabled=true;status.textContent='Submitting your review…';
            try{const response=await fetch('/api/tour-review.php',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({...values,tour_slug:tourSlug,tour_title:tourTitle})});const data=await response.json();if(!response.ok||!data.ok)throw new Error(data.message);status.className='tour-form-status success';status.textContent=data.message;submit.textContent='Submitted ✓';}
            catch(error){status.className='tour-form-status error';status.textContent=error.message||'Unable to submit review.';submit.disabled=false;}
        });
        loadReviews(reviewSection);
    }

    async function loadReviews(section) {
        try {
            const response=await fetch(`/api/tour-review.php?tour=${encodeURIComponent(tourSlug)}`,{headers:{'Accept':'application/json'}});
            const data=await response.json();if(!data.ok)return;
            const box=section.querySelector('.rating-box'),summary=box?.querySelector('div:first-child');
            if(summary){summary.querySelector('strong').textContent=data.count?ratingWord(data.averages.overall):'Not rated yet';summary.querySelector('span').textContent=stars(data.averages.overall);summary.querySelector('p').textContent=`${data.averages.overall.toFixed(1)} based on ${data.count} approved review${data.count===1?'':'s'}`;}
            const metrics=box?.querySelector('div:nth-child(2)');if(metrics){metrics.innerHTML=Object.entries(data.averages).map(([key,value])=>`<p>${capitalize(key)} ${Number(value).toFixed(1)}</p><b><i style="width:${Number(value)*20}%"></i></b>`).join('');}
            section.querySelector('.no-review')?.remove();
            let list=section.querySelector('.approved-review-list');if(!list){list=document.createElement('div');list.className='approved-review-list';section.append(list);}
            list.innerHTML=data.reviews.length?data.reviews.map(review=>`<article><header><strong>${escapeHtml(review.customer_name)}</strong><span>${stars(review.overall_rating)}</span></header><p>${escapeHtml(review.review_text)}</p><small>${new Date(review.created_at.replace(' ','T')).toLocaleDateString('en-IN',{day:'numeric',month:'short',year:'numeric'})}</small></article>`).join(''):'<p class="no-review">No approved reviews yet. Be the first to write one!</p>';
        } catch {}
    }

    function enhanceRelatedPackages() {
        document.querySelectorAll('.exact-package').forEach(card=>{
            const body=card.querySelector('.exact-body'),bottom=card.querySelector('.card-bottom'),routeText=card.querySelector('.pkg-meta')?.textContent.replace(/\s+/g,' ').trim()||'Himachal sightseeing route';
            if(!body||!bottom||body.querySelector('.related-package-details'))return;
            const details=document.createElement('div');details.className='related-package-details';
            details.innerHTML=`<div><strong><i class="fa-regular fa-lightbulb"></i> Experience</strong><p>${escapeHtml(routeText)} with day-wise sightseeing and local Himachal support.</p></div><div><strong><i class="fa-solid fa-plus"></i> Inclusions</strong><p>Hotel stay, listed meals, pickup/drop and private sightseeing transfers as mentioned in the itinerary.</p></div>`;
            bottom.replaceWith(details);
        });
    }
    function iso(date){return `${date.getFullYear()}-${String(date.getMonth()+1).padStart(2,'0')}-${String(date.getDate()).padStart(2,'0')}`;}
    function addDays(date,days){const next=new Date(date.getFullYear(),date.getMonth(),date.getDate());next.setDate(next.getDate()+days);return next;}
    function slugify(value){return value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');}
    function escapeHtml(value){const node=document.createElement('span');node.textContent=String(value||'');return node.innerHTML;}
    function capitalize(value){return value.charAt(0).toUpperCase()+value.slice(1);}
    function stars(value){const rounded=Math.round(Number(value)||0);return '★'.repeat(rounded)+'☆'.repeat(5-rounded);}
    function ratingWord(value){return value>=4.5?'Excellent':value>=4?'Very good':value>=3?'Good':value>=2?'Fair':'Poor';}
});
