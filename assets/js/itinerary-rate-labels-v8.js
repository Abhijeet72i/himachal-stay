document.addEventListener('DOMContentLoaded', () => {
    const vehicle = document.querySelector('#itineraryGeneratorForm [name="vehicle_type"]');
    if (!vehicle) return;

    const innova = [...vehicle.options].find(option => option.value === 'Innova Crysta');
    if (innova) innova.textContent = 'Innova';
});
