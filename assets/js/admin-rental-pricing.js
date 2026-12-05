document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#rentalDrawer .order-form');
    if (!form) return;
    const item = form.querySelector('[name="item_id"]');
    const quantity = form.querySelector('[name="quantity"]');
    const start = form.querySelector('[name="start_date"]');
    const end = form.querySelector('[name="end_date"]');
    const amount = form.querySelector('[name="amount"]');
    const note = form.querySelector('[name="customer_note"]');
    if (!item || !quantity || !start || !end || !amount) return;

    const rates = { '3-person tent': 600, '4-person tent': 800 };
    const summary = document.createElement('div');
    summary.className = 'admin-rental-price-summary';
    start.closest('.form-row')?.after(summary);

    const calculate = () => {
        const itemName = item.options[item.selectedIndex]?.text.trim() || '';
        const rate = rates[itemName.toLowerCase()] || 0;
        const count = Math.max(1, Number(quantity.value) || 1);
        let days = 0;
        if (start.value && end.value) {
            days = Math.max(1, Math.ceil((new Date(`${end.value}T00:00:00`) - new Date(`${start.value}T00:00:00`)) / 86400000));
        }
        const total = rate * count * days;
        summary.innerHTML = rate
            ? `<strong>${itemName}: ₹${rate.toLocaleString('en-IN')}/day</strong><span>${days ? `${days} rental day${days === 1 ? '' : 's'} × ${count} = ₹${total.toLocaleString('en-IN')}` : 'Select rental dates to calculate the total.'}</span>`
            : '<strong>Price on demand</strong><span>Enter the confirmed amount manually.</span>';
        if (total) amount.value = total.toFixed(2);
        if (total && note && !note.value.trim()) {
            const guests = itemName.toLowerCase().includes('3-person') ? ' for 3 guests' : (itemName.toLowerCase().includes('4-person') ? ' for 4 guests' : '');
            note.value = `${itemName}${guests} for ${days} day${days === 1 ? '' : 's'}.`;
        }
    };
    [item, start, end].forEach(control => control.addEventListener('change', calculate));
    quantity.addEventListener('input', calculate);
    calculate();
});
