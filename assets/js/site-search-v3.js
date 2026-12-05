document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form.header-search').forEach(form => {
        const input = form.querySelector('input[type="search"]');
        if (!input || form.dataset.searchReady) return;
        form.dataset.searchReady = 'true';
        input.name = 'q';
        input.autocomplete = 'off';
        input.setAttribute('aria-expanded', 'false');
        input.setAttribute('aria-controls', 'siteSearchResults');

        const results = document.createElement('div');
        results.className = 'site-search-results';
        results.id = 'siteSearchResults';
        results.setAttribute('role', 'listbox');
        results.hidden = true;
        form.append(results);
        let latest = [];
        let timer = 0;
        let controller = null;

        const close = () => {
            results.hidden = true;
            input.setAttribute('aria-expanded', 'false');
        };
        const render = items => {
            latest = items;
            results.innerHTML = items.length
                ? `<div class="site-search-head"><strong>Search results</strong><span>${items.length} found</span></div>` +
                  items.map((item, index) => `<a role="option" data-result-index="${index}" href="${escapeAttribute(item.url)}"><span>${escapeHtml(item.type)}</span><strong>${escapeHtml(item.title)}</strong><small>${escapeHtml(item.description)}</small></a>`).join('')
                : '<div class="site-search-empty"><strong>No matching result</strong><span>Try Shimla, Manali, Spiti, taxi, hotel or a travel term.</span><a href="/contact.php">Ask our travel team</a></div>';
            results.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        };
        const search = async () => {
            const query = input.value.trim();
            if (query.length < 1) {
                close();
                return;
            }
            controller?.abort();
            controller = new AbortController();
            results.hidden = false;
            results.innerHTML = '<div class="site-search-loading">Searching Himachal Stay…</div>';
            try {
                const response = await fetch(`/api/site-search-v3.php?q=${encodeURIComponent(query)}`, {
                    headers:{'Accept':'application/json'},
                    signal:controller.signal
                });
                const data = await response.json();
                if (!data.ok) throw new Error();
                render(data.results || []);
            } catch (error) {
                if (error.name !== 'AbortError') {
                    results.innerHTML = '<div class="site-search-empty"><strong>Search is temporarily unavailable.</strong><a href="/contact.php">Contact our travel team</a></div>';
                }
            }
        };
        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(search, 180);
        });
        input.addEventListener('focus', () => {
            if (input.value.trim()) search();
        });
        form.addEventListener('submit', event => {
            event.preventDefault();
            if (latest[0]) {
                location.href = latest[0].url;
            } else {
                search();
            }
        });
        document.addEventListener('click', event => {
            if (!form.contains(event.target)) close();
        });
        input.addEventListener('keydown', event => {
            if (event.key === 'Escape') close();
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                results.querySelector('a[role="option"]')?.focus();
            }
        });
    });

    function escapeHtml(value) {
        const node = document.createElement('span');
        node.textContent = String(value || '');
        return node.innerHTML;
    }
    function escapeAttribute(value) {
        return String(value || '').replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;');
    }
});
