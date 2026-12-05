(function () {
    'use strict';

    const DAY = 86400000;
    const initialized = new WeakSet();

    function pad(value) {
        return String(value).padStart(2, '0');
    }

    function localDateValue(date) {
        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
    }

    function localDateTimeValue(date) {
        return `${localDateValue(date)}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
    }

    function today() {
        const value = new Date();
        return new Date(value.getFullYear(), value.getMonth(), value.getDate());
    }

    function parseValue(input) {
        if (!input?.value) return null;
        const value = input.type === 'datetime-local'
            ? new Date(input.value)
            : new Date(`${input.value}T00:00:00`);
        return Number.isNaN(value.getTime()) ? null : value;
    }

    function minimumValue(input) {
        if (input.type === 'datetime-local') {
            const value = new Date();
            value.setSeconds(0, 0);
            value.setMinutes(Math.ceil(value.getMinutes() / 15) * 15);
            return localDateTimeValue(value);
        }
        return localDateValue(today());
    }

    function announceChange(input) {
        input.dispatchEvent(new Event('input', {bubbles: true}));
        input.dispatchEvent(new Event('change', {bubbles: true}));
    }

    function openPicker(input) {
        input.focus({preventScroll: true});
        if (typeof input.showPicker !== 'function') return;
        try {
            input.showPicker();
        } catch {
            // The normal browser date indicator remains available as fallback.
        }
    }

    function setupInput(input) {
        if (initialized.has(input) || input.closest('/control-center/')) return;
        initialized.add(input);
        input.disabled = false;
        input.readOnly = false;
        input.classList.add('hs-calendar-ready');
        input.setAttribute('autocomplete', 'off');

        const minimum = minimumValue(input);
        if (!input.min || input.min < minimum) input.min = minimum;
        if (input.value && input.value < input.min) {
            input.value = input.min;
            announceChange(input);
        }

        // Runs before the older bubble listener that cancelled pointerdown.
        // Keeping the browser's default action makes the native picker reliable.
        input.addEventListener('pointerdown', (event) => {
            event.stopImmediatePropagation();
        }, {capture: true});

        input.addEventListener('click', (event) => {
            event.stopPropagation();
            openPicker(input);
        });

        input.addEventListener('keydown', (event) => {
            if (!['Enter', ' ', 'ArrowDown'].includes(event.key)) return;
            event.preventDefault();
            openPicker(input);
        });

        input.addEventListener('change', () => {
            if (input.value && input.value < input.min) input.value = input.min;
            constrainDatePairs(input.form || input.closest('form') || document);
        });
    }

    function nextAllowed(primary, secondary) {
        const value = parseValue(primary);
        if (!value) return secondary.type === 'datetime-local' ? minimumValue(secondary) : localDateValue(today());
        if (secondary.type === 'datetime-local') {
            value.setMinutes(value.getMinutes() + 15);
            return localDateTimeValue(value);
        }
        value.setTime(value.getTime() + DAY);
        return localDateValue(value);
    }

    function applyPair(primary, secondary) {
        if (!primary || !secondary || primary === secondary) return;
        const minimum = nextAllowed(primary, secondary);
        secondary.min = minimum;
        if (secondary.value && secondary.value < minimum) {
            secondary.value = minimum;
            announceChange(secondary);
        }
    }

    function find(scope, selectors) {
        for (const selector of selectors) {
            const input = scope.querySelector(selector);
            if (input) return input;
        }
        return null;
    }

    function constrainDatePairs(scope) {
        const primary = find(scope, [
            '[data-live-primary-date]',
            'input[name="check_in"]',
            'input[name="travel_date"]',
            'input[name="start_date"]',
            'input[name="pickup"][type="datetime-local"]',
            'input[name="pickup_date"]'
        ]);
        const secondary = find(scope, [
            '[data-live-secondary-date]',
            'input[name="check_out"]',
            'input[name="return_date"]',
            'input[name="end_date"]',
            'input[name="return"][type="datetime-local"]',
            'input[name="drop_date"]'
        ]);
        applyPair(primary, secondary);
    }

    function setupScope(scope) {
        const inputs = scope.matches?.('input[type="date"],input[type="datetime-local"]')
            ? [scope]
            : [...scope.querySelectorAll('input[type="date"],input[type="datetime-local"]')];
        inputs.forEach(setupInput);

        const forms = new Set(inputs.map(input => input.form || input.closest('form')).filter(Boolean));
        forms.forEach(constrainDatePairs);
    }

    function boot() {
        setupScope(document);
        document.documentElement.classList.add('hs-calendars-active');

        const observer = new MutationObserver((mutations) => {
            for (const mutation of mutations) {
                for (const node of mutation.addedNodes) {
                    if (node.nodeType === Node.ELEMENT_NODE) setupScope(node);
                }
            }
        });
        observer.observe(document.body, {childList: true, subtree: true});
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot, {once: true});
    } else {
        boot();
    }
})();

