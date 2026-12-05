document.addEventListener('DOMContentLoaded', () => {
    const prices = {
        Shimla: 'from ₹6,999/person',
        Manali: 'from ₹8,999/person',
        Dharamshala: 'from ₹9,999/person',
        Dalhousie: 'from ₹16,999/person',
        Kinnaur: 'from ₹18,499/person',
        Spiti: 'from ₹24,999/person'
    };

    document.querySelectorAll('#itineraryGeneratorForm input[name="destination"]').forEach((input) => {
        const chip = input.nextElementSibling;
        if (!chip || chip.querySelector('.destination-start-price')) return;
        const price = document.createElement('small');
        price.className = 'destination-start-price';
        price.textContent = prices[input.value] || 'Price on request';
        chip.append(price);
    });
});
