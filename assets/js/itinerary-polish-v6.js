document.addEventListener('DOMContentLoaded', () => {
    const benefit = [...document.querySelectorAll('.itinerary-benefits li')].find(item => item.textContent.toLowerCase().includes('camping choices'));
    if (benefit) benefit.innerHTML = '<i class="fa-solid fa-check"></i> Budget, comfort, luxury, homestay and hostel choices · camping coming soon';

    const result = document.getElementById('itineraryResult');
    if (!result) return;
    const polish = () => {
        [...result.querySelectorAll('.price-card li')].forEach(row => {
            if (row.textContent.includes('Optional seasonal activities')) {
                const amount = row.querySelector('strong');
                if (amount) amount.textContent = 'On request';
            }
        });
    };
    new MutationObserver(polish).observe(result, {childList:true,subtree:true});
    polish();
});
