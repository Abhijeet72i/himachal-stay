document.addEventListener('DOMContentLoaded', () => {
    const data = window.hsHotelDetail || {};
    const modal = document.querySelector('[data-hotel-modal]');
    const bookingForm = document.querySelector('[data-hotel-booking-form]');
    const bookingStatus = document.querySelector('[data-hotel-status]');
    const dateForm = document.querySelector('.hd-date-form');
    const params = new URLSearchParams(location.search);

    document.querySelectorAll('[data-gallery-image]').forEach(button => button.addEventListener('click', () => {
        const lightbox=document.querySelector('[data-hd-lightbox]');
        lightbox.querySelector('img').src=button.dataset.galleryImage;
        lightbox.classList.add('open');
    }));
    const lightbox=document.querySelector('[data-hd-lightbox]');
    lightbox?.querySelector('button')?.addEventListener('click',()=>lightbox.classList.remove('open'));
    lightbox?.addEventListener('click',event=>{if(event.target===lightbox)lightbox.classList.remove('open');});

    function openBooking(button) {
        bookingForm.reset();
        bookingForm.elements.hotel.value=data.name;
        bookingForm.elements.destination.value=data.destination;
        bookingForm.elements.nightly_rate.value=button.dataset.rate||data.rate;
        ['check_in','check_out','guests'].forEach(name=>{
            const value=dateForm?.elements[name]?.value||params.get(name);
            if(value) bookingForm.elements[name].value=value;
        });
        const room=button.dataset.room||'Hotel room';
        bookingForm.elements.message.value=`Requested room: ${room}. Starting room rate: ₹${button.dataset.rate||data.rate} per night.`;
        document.querySelector('[data-hotel-summary]').textContent=`${room} · ${data.destination}`;
        bookingStatus.textContent='';
        bookingForm.querySelector('button[type="submit"]').disabled=false;
        modal.classList.add('open');
    }
    document.querySelectorAll('[data-open-booking]').forEach(button=>button.addEventListener('click',()=>openBooking(button)));
    document.querySelector('[data-hotel-close]')?.addEventListener('click',()=>modal.classList.remove('open'));
    modal?.addEventListener('click',event=>{if(event.target===modal)modal.classList.remove('open');});
    bookingForm?.addEventListener('submit',async event=>{
        event.preventDefault();
        const payload=Object.fromEntries(new FormData(bookingForm));
        if(payload.check_out<=payload.check_in){bookingStatus.className='hotel-status error';bookingStatus.textContent='Check-out must be after check-in.';return;}
        const submit=bookingForm.querySelector('button[type="submit"]');submit.disabled=true;bookingStatus.textContent='Sending request…';
        try{const response=await fetch('/api/hotel-booking-v1.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});const result=await response.json();if(!response.ok||!result.ok)throw new Error(result.message);bookingStatus.className='hotel-status success';bookingStatus.textContent=`Request received. Reference ${result.reference}. Estimated total ₹${Number(result.amount).toLocaleString('en-IN')}.`;}
        catch(error){bookingStatus.className='hotel-status error';bookingStatus.textContent=error.message;submit.disabled=false;}
    });

    const reviewModal=document.querySelector('[data-review-modal]');
    document.querySelector('[data-review-open]')?.addEventListener('click',()=>reviewModal.classList.add('open'));
    document.querySelector('[data-review-close]')?.addEventListener('click',()=>reviewModal.classList.remove('open'));
    const reviewForm=reviewModal?.querySelector('form');
    reviewForm?.addEventListener('submit',async event=>{
        event.preventDefault();const values=Object.fromEntries(new FormData(reviewForm));const rating=values.overall_rating;
        const payload={...values,tour_slug:`hotel-${data.slug}`,tour_title:data.name,transport_rating:rating,food_rating:rating,hospitality_rating:rating,destination_rating:rating};
        const status=document.querySelector('[data-review-status]');status.textContent='Submitting…';
        try{const response=await fetch('/api/tour-review.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});const result=await response.json();if(!response.ok||!result.ok)throw new Error(result.message);status.textContent=result.message;reviewForm.querySelector('button').disabled=true;}
        catch(error){status.textContent=error.message;}
    });
    async function loadReviews(){
        try{const response=await fetch(`/api/tour-review.php?tour=${encodeURIComponent(`hotel-${data.slug}`)}`);const result=await response.json();if(!result.ok)return;document.querySelector('[data-review-count]').textContent=`${result.count} approved review${result.count===1?'':'s'}`;document.querySelector('[data-review-average]').textContent=Number(result.averages.overall).toFixed(1);document.querySelector('[data-review-word]').textContent=result.count?'Guest rating':'Not rated yet';document.querySelectorAll('.hd-review-box progress').forEach(item=>item.value=result.averages.overall);document.querySelector('[data-approved-reviews]').innerHTML=result.reviews.map(review=>`<article><strong>${review.customer_name}</strong><p>${review.review_text}</p><small>★ ${review.overall_rating}/5</small></article>`).join('');}catch(error){}
    }
    loadReviews();
});
