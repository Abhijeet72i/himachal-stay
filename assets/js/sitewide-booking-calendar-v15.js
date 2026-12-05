(function () {
    'use strict';
    const ready = new WeakSet();
    const pad = value => String(value).padStart(2, '0');
    const isoDate = date => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
    const isoTime = date => `${isoDate(date)}T${pad(date.getHours())}:${pad(date.getMinutes())}`;

    function currentMinimum(input) {
        const now = new Date();
        if (input.type === 'datetime-local') {
            now.setSeconds(0, 0);
            now.setMinutes(Math.ceil(now.getMinutes() / 15) * 15);
            return isoTime(now);
        }
        return isoDate(now);
    }

    function parse(input) {
        if (!input?.value) return null;
        const date = new Date(input.type === 'date' ? `${input.value}T00:00:00` : input.value);
        return Number.isNaN(date.getTime()) ? null : date;
    }

    function show(input) {
        input.focus({preventScroll: true});
        if (typeof input.showPicker === 'function') {
            try { input.showPicker(); } catch {}
        }
    }

    function setup(input) {
        if (ready.has(input)) return;
        ready.add(input);
        input.disabled = false;
        input.readOnly = false;
        input.classList.add('hs-calendar-ready');
        input.autocomplete = 'off';
        const minimum = currentMinimum(input);
        if (!input.min || input.min < minimum) input.min = minimum;
        if (input.value && input.value < input.min) input.value = input.min;

        // The old homepage handler prevented the native action. This capture
        // listener keeps the default browser picker and blocks that old handler.
        input.addEventListener('pointerdown', event => event.stopImmediatePropagation(), {capture: true});
        input.addEventListener('click', event => {
            event.stopPropagation();
            show(input);
        });
        input.addEventListener('keydown', event => {
            if (!['Enter', ' ', 'ArrowDown'].includes(event.key)) return;
            event.preventDefault();
            show(input);
        });
        input.addEventListener('change', () => constrain(input.form || document));
    }

    function queryFirst(scope, selectors) {
        for (const selector of selectors) {
            const found = scope.querySelector(selector);
            if (found) return found;
        }
        return null;
    }

    function constrain(scope) {
        const first = queryFirst(scope, [
            '[data-live-primary-date]',
            'input[name="check_in"]',
            'input[name="travel_date"]',
            'input[name="start_date"]',
            'input[name="pickup"][type="datetime-local"]',
            'input[name="pickup_date"]'
        ]);
        const second = queryFirst(scope, [
            '[data-live-secondary-date]',
            'input[name="check_out"]',
            'input[name="return_date"]',
            'input[name="end_date"]',
            'input[name="return"][type="datetime-local"]',
            'input[name="drop_date"]'
        ]);
        if (!first || !second || first === second) return;
        const date = parse(first);
        if (!date) return;
        if (second.type === 'datetime-local') date.setMinutes(date.getMinutes() + 15);
        else date.setDate(date.getDate() + 1);
        const minimum = second.type === 'datetime-local' ? isoTime(date) : isoDate(date);
        second.min = minimum;
        if (second.value && second.value < minimum) {
            second.value = minimum;
            second.dispatchEvent(new Event('change', {bubbles: true}));
        }
    }

    function scan(root) {
        const inputs = root.matches?.('input[type="date"],input[type="datetime-local"]')
            ? [root]
            : [...root.querySelectorAll('input[type="date"],input[type="datetime-local"]')];
        inputs.forEach(setup);
        new Set(inputs.map(input => input.form).filter(Boolean)).forEach(constrain);
    }

    function boot() {
        scan(document);
        document.documentElement.classList.add('hs-calendars-active');
        new MutationObserver(records => records.forEach(record => record.addedNodes.forEach(node => {
            if (node.nodeType === 1) scan(node);
        }))).observe(document.body, {childList: true, subtree: true});
    }

    document.readyState === 'loading'
        ? document.addEventListener('DOMContentLoaded', boot, {once: true})
        : boot();
})();

