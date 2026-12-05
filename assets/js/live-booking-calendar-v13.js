document.addEventListener('DOMContentLoaded', () => {
    const inputs = [...document.querySelectorAll('.booking-shell input.live-date-input[type="date"]')];

    inputs.forEach((input) => {
        input.removeAttribute('disabled');
        input.readOnly = false;

        input.addEventListener('pointerdown', (event) => {
            if (typeof input.showPicker !== 'function') return;
            try {
                event.preventDefault();
                input.focus({preventScroll: true});
                input.showPicker();
            } catch {
                input.focus({preventScroll: true});
            }
        });

        input.addEventListener('keydown', (event) => {
            if (!['Enter', ' '].includes(event.key) || typeof input.showPicker !== 'function') return;
            event.preventDefault();
            try {
                input.showPicker();
            } catch {
                input.focus();
            }
        });
    });
});
