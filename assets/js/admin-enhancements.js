document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const header = document.querySelector('.admin-header');
    if (!header || header.querySelector('.admin-top-tools')) return;

    const tools = document.createElement('div');
    tools.className = 'admin-top-tools';
    tools.innerHTML = '<button type=button class=theme-toggle aria-label=Toggle night mode title=Toggle night mode><span>Dark</span></button>' +
        '<div class=notification-center>' +
        '<button type=button class=notification-toggle aria-label=Notifications title=Notifications><span hidden>0</span></button>' +
        '<section class=notification-dropdown><header><strong>Notifications</strong><button type=button data-mark-read>Mark all read</button></header><div class=notification-list><p>Loading...</p></div></section>' +
        '</div>';
    const siteLink = header.querySelector('.site-link');
    header.insertBefore(tools, siteLink || null);

    const themeButton = tools.querySelector('.theme-toggle');
    const applyTheme = (theme) => {
        body.classList.toggle('admin-dark', theme === 'dark');
        themeButton.querySelector('span').textContent = theme === 'dark' ? 'Light' : 'Dark';
        themeButton.title = theme === 'dark' ? 'Use normal view' : 'Use night view';
    };
    applyTheme(localStorage.getItem('hs_admin_theme') || 'light');
    themeButton.addEventListener('click', () => {
        const theme = body.classList.contains('admin-dark') ? 'light' : 'dark';
        localStorage.setItem('hs_admin_theme', theme);
        applyTheme(theme);
    });

    const center = tools.querySelector('.notification-center');
    const dropdown = tools.querySelector('.notification-dropdown');
    document.body.appendChild(dropdown);
    const badge = tools.querySelector('.notification-toggle span');
    const list = dropdown.querySelector('.notification-list');
    const readKey = 'hs_admin_read_notification_uids_v1';
    let lastItems = [];
    const getRead = () => {
        try { return new Set(JSON.parse(localStorage.getItem(readKey) || '[]')); } catch { return new Set(); }
    };
    const saveRead = (set) => localStorage.setItem(readKey, JSON.stringify([...set].slice(-300)));
    const escapeHtml = (text) => {
        const node = document.createElement('span');
        node.textContent = text || '';
        return node.innerHTML;
    };
    const applyBadge = (items) => {
        const read = getRead();
        const unread = items.filter((item) => !read.has(String(item.uid || ''))).length;
        badge.textContent = unread;
        badge.hidden = unread < 1;
    };
    const loadNotifications = async () => {
        try {
            const response = await fetch('/control-center/notifications.php', {headers:{'Accept':'application/json'}, cache:'no-store'});
            if (!response.ok) throw new Error('Notification request failed');
            const data = await response.json();
            if (!data.ok) throw new Error(data.message || 'Notifications unavailable');
            lastItems = Array.isArray(data.items) ? data.items : [];
            const read = getRead();
            applyBadge(lastItems);
            list.innerHTML = lastItems.length ? lastItems.map((item) => {
                const uid = String(item.uid || '');
                const unread = !read.has(uid);
                return '<a href="' + escapeHtml(item.url) + '" data-notification-uid="' + escapeHtml(uid) + '" class="' + (unread ? 'unread' : '') + '">' +
                    '<span class=notification-kind>' + escapeHtml((item.kind || '?').slice(0, 1).toUpperCase()) + '</span>' +
                    '<div><strong>' + escapeHtml(item.title) + '</strong><small>' + escapeHtml(item.subtitle) + '</small><time>' + escapeHtml(item.created_at) + '</time></div>' +
                    '</a>';
            }).join('') : '<p>No recent notifications.</p>';
        } catch {
            list.innerHTML = '<p>Notifications are temporarily unavailable.</p>';
        }
    };
    tools.querySelector('.notification-toggle').addEventListener('click', (event) => {
        event.stopPropagation();
        dropdown.classList.toggle('open');
        if (dropdown.classList.contains('open')) loadNotifications();
    });
    list.addEventListener('click', (event) => {
        const link = event.target.closest('[data-notification-uid]');
        if (!link) return;
        const read = getRead();
        read.add(String(link.dataset.notificationUid || ''));
        saveRead(read);
        link.classList.remove('unread');
        applyBadge(lastItems);
    }, true);
    dropdown.querySelector('[data-mark-read]').addEventListener('click', async () => {
        const read = getRead();
        lastItems.forEach((item) => read.add(String(item.uid || '')));
        saveRead(read);
        await fetch('/control-center/notifications.php', {method:'POST',headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}}).catch(() => {});
        await loadNotifications();
    });
    document.addEventListener('click', (event) => {
        if (!center.contains(event.target) && !dropdown.contains(event.target)) dropdown.classList.remove('open');
    });
    loadNotifications();
    setInterval(loadNotifications, 60000);

    const avatarUrl = (email) => '/api/customer-avatar.php?email=' + encodeURIComponent(email);
    document.querySelectorAll('a[href^= mailto:]').forEach((link) => {
        const email = link.getAttribute('href').replace(/^mailto:/i, '').split('?')[0];
        const cell = link.closest('td');
        if (!cell || cell.querySelector('.customer-avatar')) return;
        const image = document.createElement('img');
        image.className = 'customer-avatar';
        image.src = avatarUrl(email);
        image.alt = '';
        cell.prepend(image);
        cell.classList.add('has-customer-avatar');
    });
    document.querySelectorAll('.receipt-grid section').forEach((section) => {
        if (section.querySelector('.customer-avatar')) return;
        const match = section.textContent.match(/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i);
        if (!match) return;
        const image = document.createElement('img');
        image.className = 'customer-avatar receipt-avatar';
        image.src = avatarUrl(match[0]);
        image.alt = 'Customer profile';
        section.prepend(image);
    });
});
