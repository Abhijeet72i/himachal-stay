document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('onlineServiceForm');
    if (!form || form.querySelector('[name="service"]')?.value !== 'Rental accessories') return;

    const item = form.querySelector('[name="rental_item"]');
    const quantity = form.querySelector('[name="quantity"]');
    const start = form.querySelector('[name="travel_date"]');
    const end = form.querySelector('[name="return_date"]');
    const message = form.querySelector('[name="message"]')?.closest('label');
    const submit = form.querySelector('[type="submit"]');
    if (!item || !quantity || !start || !end || !submit) return;

    const rates = { '3-person tent': 600, '4-person tent': 800 };
    const hidden = (name) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        form.append(input);
        return input;
    };
    const daysInput = hidden('number_of_days');
    const rateInput = hidden('daily_rate');
    const totalInput = hidden('estimated_total');
    const advanceInput = hidden('advance_preference');
    const advanceAmountInput = hidden('estimated_advance');

    const card = document.createElement('section');
    card.className = 'public-rental-price-card';
    card.innerHTML = `
        <strong>Tent rental prices</strong>
        <div><span>3-Person Tent</span><b>₹600/day</b></div>
        <div><span>4-Person Tent</span><b>₹800/day</b></div>
        <p data-rental-estimate>Select the tent and rental dates to calculate your total.</p>
        <label>Advance preference
            <select data-advance-preference>
                <option value="25">25% advance</option>
                <option value="30">30% advance</option>
                <option value="100">Full payment</option>
                <option value="0">Decide later</option>
            </select>
        </label>`;
    (message || submit).before(card);

    const estimate = card.querySelector('[data-rental-estimate]');
    const advanceSelect = card.querySelector('[data-advance-preference]');
    const calculate = () => {
        const rate = rates[item.value.trim().toLowerCase()] || 0;
        let days = 0;
        if (start.value && end.value) {
            days = Math.max(1, Math.ceil((new Date(`${end.value}T00:00:00`) - new Date(`${start.value}T00:00:00`)) / 86400000));
        }
        const count = Math.max(1, Number(quantity.value) || 1);
        const total = rate * days * count;
        const percent = Number(advanceSelect.value) || 0;
        const advance = total * percent / 100;

        daysInput.value = days || '';
        rateInput.value = rate || '';
        totalInput.value = total || '';
        advanceInput.value = percent ? `${percent}%` : 'Decide later';
        advanceAmountInput.value = advance || '';

        estimate.innerHTML = total
            ? `<strong>${days} day${days === 1 ? '' : 's'} × ${count} × ₹${rate.toLocaleString('en-IN')}</strong><br>Estimated total: <b>₹${total.toLocaleString('en-IN')}</b> · ${percent ? `${percent}% advance: ₹${advance.toLocaleString('en-IN')}` : 'Advance can be decided later'}`
            : 'Select the tent and rental dates to calculate your total.';
    };
    [item, quantity, start, end, advanceSelect].forEach(control => control.addEventListener('change', calculate));
    quantity.addEventListener('input', calculate);

    const advanceButton = document.createElement('button');
    advanceButton.type = 'button';
    advanceButton.className = 'advance-booking-button';
    advanceButton.innerHTML = 'Advance booking <i class="fa-solid fa-wallet"></i>';
    advanceButton.addEventListener('click', () => {
        if (!form.reportValidity()) return;
        if (advanceSelect.value === '0') advanceSelect.value = '25';
        calculate();
        form.requestSubmit(submit);
    });
    submit.before(advanceButton);
    calculate();
});
