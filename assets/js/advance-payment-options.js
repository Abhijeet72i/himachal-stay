document.addEventListener('DOMContentLoaded', () => {
    const totalInput = document.querySelector('input[name="amount"]');
    const advanceInput = document.querySelector('input[name="advance_amount"]');
    const balanceValue = document.querySelector('.balance-box strong');
    if (!totalInput || !advanceInput || !balanceValue) return;

    const presets = document.createElement('div');
    presets.className = 'advance-presets';
    presets.innerHTML = `<span>Quick advance</span>
        <button type="button" data-advance-percent="25">25%</button>
        <button type="button" data-advance-percent="30">30%</button>
        <button type="button" data-advance-percent="100">Full advance</button>`;
    advanceInput.closest('.form-row')?.after(presets);

    const formatMoney = (amount) => `₹${amount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    const updateBalance = () => {
        const total = Math.max(0, Number(totalInput.value) || 0);
        const advance = Math.min(total, Math.max(0, Number(advanceInput.value) || 0));
        balanceValue.textContent = formatMoney(Math.max(0, total - advance));
        presets.querySelectorAll('button').forEach((button) => {
            const expected = total * (Number(button.dataset.advancePercent) / 100);
            button.classList.toggle('active', total > 0 && Math.abs(advance - expected) < 0.01);
        });
    };
    presets.addEventListener('click', (event) => {
        const button = event.target.closest('[data-advance-percent]');
        if (!button) return;
        const total = Math.max(0, Number(totalInput.value) || 0);
        if (total <= 0) {
            totalInput.focus();
            return;
        }
        advanceInput.value = (total * Number(button.dataset.advancePercent) / 100).toFixed(2);
        updateBalance();
    });
    totalInput.addEventListener('input', updateBalance);
    advanceInput.addEventListener('input', updateBalance);
    updateBalance();
});
