(function () {
    const DEFAULT_SIZE = 10;
    const tableStates = new WeakMap();

    document.addEventListener('DOMContentLoaded', () => {
        if (document.body.classList.contains('receipt-page')) return;

        document.querySelectorAll('table').forEach((table, index) => {
            if (shouldPaginate(table)) setupPagination(table, index);
        });

        document.addEventListener('hs:table-filtered', () => {
            document.querySelectorAll('table[data-hs-paginated]').forEach(table => refresh(table, true));
        });
    });

    function shouldPaginate(table) {
        if (table.dataset.noPagination !== undefined || table.dataset.hsPaginated !== undefined) return false;
        if (!table.tBodies.length || table.closest('.receipt-page,.receipt-card,.receipt-document')) return false;
        if (table.closest('table') !== table) return false;
        return true;
    }

    function setupPagination(table, index) {
        table.dataset.hsPaginated = 'true';
        const controls = document.createElement('nav');
        controls.className = 'hs-table-pagination';
        controls.setAttribute('aria-label', `Table ${index + 1} pagination`);
        controls.innerHTML = `
            <label class="hs-page-size">Show
                <select aria-label="Records per page">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                records
            </label>
            <span class="hs-page-summary" aria-live="polite"></span>
            <div class="hs-page-buttons">
                <button type="button" data-page-action="previous">Previous</button>
                <span class="hs-page-numbers"></span>
                <button type="button" data-page-action="next">Next</button>
            </div>`;

        const wrapper = table.closest('.table-wrap,.order-table-wrap');
        (wrapper || table).insertAdjacentElement('afterend', controls);
        const state = {page:1, size:DEFAULT_SIZE, controls, observer:null, refreshTimer:0};
        tableStates.set(table, state);

        controls.querySelector('select').addEventListener('change', event => {
            state.size = Number(event.target.value) || DEFAULT_SIZE;
            state.page = 1;
            refresh(table);
        });
        controls.addEventListener('click', event => {
            const button = event.target.closest('button[data-page],button[data-page-action]');
            if (!button || button.disabled) return;
            const pages = pageCount(table);
            if (button.dataset.page) state.page = Number(button.dataset.page);
            if (button.dataset.pageAction === 'previous') state.page = Math.max(1, state.page - 1);
            if (button.dataset.pageAction === 'next') state.page = Math.min(pages, state.page + 1);
            refresh(table);
            table.scrollIntoView({behavior:'smooth', block:'start'});
        });

        state.observer = new MutationObserver(mutations => {
            if (!mutations.some(mutation => mutation.type === 'childList' || mutation.attributeName === 'hidden' || mutation.attributeName === 'style')) return;
            clearTimeout(state.refreshTimer);
            state.refreshTimer = setTimeout(() => refresh(table, true), 40);
        });
        state.observer.observe(table.tBodies[0], {
            childList:true,
            subtree:false,
            attributes:true,
            attributeFilter:['hidden','style']
        });
        refresh(table);
    }

    function dataRows(table) {
        const rows = [...table.tBodies[0].rows];
        rows.forEach(row => row.classList.remove('hs-page-hidden'));
        return rows.filter(row => !row.classList.contains('empty') && !row.hidden && getComputedStyle(row).display !== 'none');
    }

    function pageCount(table) {
        const state = tableStates.get(table);
        return Math.max(1, Math.ceil(dataRows(table).length / state.size));
    }

    function refresh(table, resetPage = false) {
        const state = tableStates.get(table);
        if (!state) return;
        const rows = dataRows(table);
        const total = rows.length;
        const pages = Math.max(1, Math.ceil(total / state.size));
        if (resetPage) state.page = 1;
        state.page = Math.min(Math.max(1, state.page), pages);
        const start = (state.page - 1) * state.size;
        const end = Math.min(total, start + state.size);

        rows.forEach((row, rowIndex) => {
            row.classList.toggle('hs-page-hidden', rowIndex < start || rowIndex >= end);
        });
        renderControls(state, total, pages, start, end);
    }

    function renderControls(state, total, pages, start, end) {
        state.controls.querySelector('.hs-page-summary').textContent = total
            ? `Showing ${start + 1}–${end} of ${total}`
            : 'Showing 0 records';
        const previous = state.controls.querySelector('[data-page-action="previous"]');
        const next = state.controls.querySelector('[data-page-action="next"]');
        previous.disabled = state.page <= 1 || total === 0;
        next.disabled = state.page >= pages || total === 0;

        const numbers = state.controls.querySelector('.hs-page-numbers');
        numbers.innerHTML = '';
        pageItems(state.page, pages).forEach(item => {
            if (item === '…') {
                const ellipsis = document.createElement('span');
                ellipsis.className = 'hs-page-ellipsis';
                ellipsis.textContent = '…';
                numbers.append(ellipsis);
                return;
            }
            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.page = String(item);
            button.textContent = String(item);
            button.className = item === state.page ? 'active' : '';
            button.setAttribute('aria-label', `Go to page ${item}`);
            if (item === state.page) button.setAttribute('aria-current', 'page');
            numbers.append(button);
        });
    }

    function pageItems(current, pages) {
        if (pages <= 9) return Array.from({length:pages}, (_, index) => index + 1);
        const items = new Set([1, 2, pages - 1, pages, current - 2, current - 1, current, current + 1, current + 2]);
        const sorted = [...items].filter(page => page >= 1 && page <= pages).sort((a, b) => a - b);
        const result = [];
        sorted.forEach((page, index) => {
            if (index && page - sorted[index - 1] > 1) result.push('…');
            result.push(page);
        });
        return result;
    }
})();
