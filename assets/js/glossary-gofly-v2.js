document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.glossary-page');
    const hero = page?.querySelector('.glossary-hero__inner');
    const index = page?.querySelector('.glossary-index');
    const content = page?.querySelector('.glossary-content');
    if (!page || !hero || !index || !content) return;

    page.classList.add('glossary-gofly');
    const cards = [...page.querySelectorAll('.glossary-card')];
    const letters = ['#', ...'ABCDEFGHIJKLMNOPQRSTUVWXYZ'];
    const termMap = new Map();

    cards.forEach(card => {
        const term = card.querySelector('h3')?.textContent.trim() || '';
        const definition = card.querySelector('p')?.textContent.trim() || '';
        const first = /^[A-Z]/i.test(term) ? term[0].toUpperCase() : '#';
        card.dataset.term = term.toLowerCase();
        card.dataset.definition = definition.toLowerCase();
        card.dataset.letter = first;
        card.setAttribute('aria-label', `${term}: ${definition}`);
        if (!termMap.has(first)) termMap.set(first, []);
        termMap.get(first).push({term, card});
    });

    const search = document.createElement('div');
    search.className = 'glossary-search';
    search.innerHTML = `
        <label>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
            <input type="search" placeholder="Search a destination, activity, vehicle or travel term…" aria-label="Search the travel glossary">
        </label>
        <button type="button">Search glossary</button>`;
    const count = document.createElement('span');
    count.className = 'glossary-result-count';
    count.setAttribute('aria-live', 'polite');
    hero.querySelector('p').insertAdjacentElement('afterend', search);
    search.insertAdjacentElement('afterend', count);

    const title = document.createElement('p');
    title.className = 'glossary-index__title';
    title.innerHTML = `Browse all terms <span>${cards.length}</span>`;
    index.replaceChildren(title);
    letters.forEach(letter => {
        const group = document.createElement('div');
        group.className = `glossary-index__group${termMap.has(letter) ? '' : ' is-empty'}`;
        const heading = document.createElement('span');
        heading.textContent = letter;
        group.append(heading);
        (termMap.get(letter) || []).forEach(({term, card}) => {
            const link = document.createElement('a');
            link.href = `#${card.id}`;
            link.textContent = term;
            link.dataset.termTarget = card.id;
            group.append(link);
        });
        index.append(group);
    });

    const alpha = page.querySelector('.glossary-alpha');
    alpha?.querySelectorAll('a,span').forEach(item => {
        item.title = item.matches('a') ? `Jump to ${item.textContent}` : `No ${item.textContent} terms yet`;
    });

    const noResults = document.createElement('div');
    noResults.className = 'glossary-no-results';
    noResults.innerHTML = '<strong>No matching travel term found.</strong><span>Try a destination such as Shimla, Manali, Spiti, taxi, stay or adventure.</span>';
    content.append(noResults);

    const input = search.querySelector('input');
    const button = search.querySelector('button');
    const filter = () => {
        const query = input.value.trim().toLowerCase();
        let visible = 0;
        cards.forEach(card => {
            const matches = !query || card.dataset.term.includes(query) || card.dataset.definition.includes(query);
            card.hidden = !matches;
            if (matches) visible++;
        });
        page.querySelectorAll('.glossary-letter').forEach(section => {
            section.hidden = ![...section.querySelectorAll('.glossary-card')].some(card => !card.hidden);
        });
        index.querySelectorAll('a[data-term-target]').forEach(link => {
            link.hidden = document.getElementById(link.dataset.termTarget)?.hidden ?? true;
        });
        index.querySelectorAll('.glossary-index__group').forEach(group => {
            const hasLink = [...group.querySelectorAll('a')].some(link => !link.hidden);
            group.style.display = query && !hasLink ? 'none' : '';
        });
        count.textContent = query
            ? `${visible} matching term${visible === 1 ? '' : 's'}`
            : `${cards.length} Himachal travel terms`;
        noResults.classList.toggle('is-visible', visible === 0);
    };

    input.addEventListener('input', filter);
    input.addEventListener('search', filter);
    button.addEventListener('click', () => {
        filter();
        content.querySelector('.glossary-letter:not([hidden]),.glossary-no-results.is-visible')?.scrollIntoView({behavior:'smooth', block:'start'});
    });
    search.addEventListener('submit', event => event.preventDefault());

    page.addEventListener('click', event => {
        const anchor = event.target.closest('.glossary-alpha a,.glossary-index a');
        if (!anchor || !anchor.hash) return;
        const target = document.querySelector(anchor.hash);
        if (!target) return;
        event.preventDefault();
        target.scrollIntoView({behavior:'smooth', block:'start'});
        history.replaceState(null, '', anchor.hash);
    });

    cards.forEach(card => {
        card.addEventListener('focus', () => card.classList.add('is-keyboard-active'));
        card.addEventListener('blur', () => card.classList.remove('is-keyboard-active'));
    });

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const letter = entry.target.querySelector('h2')?.textContent.trim();
            alpha?.querySelectorAll('a').forEach(link => link.classList.toggle('is-active', link.textContent.trim() === letter));
        });
    }, {rootMargin:'-25% 0px -65% 0px', threshold:0});
    page.querySelectorAll('.glossary-letter').forEach(section => observer.observe(section));
    filter();
});
