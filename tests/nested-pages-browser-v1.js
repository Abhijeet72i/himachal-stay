const endpoint = 'http://127.0.0.1:9223';
const wait = ms => new Promise(resolve => setTimeout(resolve, ms));

async function connect() {
    const targets = await fetch(`${endpoint}/json/list`).then(response => response.json());
    const page = targets.find(item => item.type === 'page');
    if (!page) throw new Error('No browser page found.');
    const socket = new WebSocket(page.webSocketDebuggerUrl);
    await new Promise((resolve, reject) => { socket.onopen = resolve; socket.onerror = reject; });
    let sequence = 0;
    const pending = new Map();
    socket.onmessage = async event => {
        const message = JSON.parse(typeof event.data === 'string' ? event.data : await event.data.text());
        if (!message.id || !pending.has(message.id)) return;
        const request = pending.get(message.id);
        pending.delete(message.id);
        message.error ? request.reject(new Error(message.error.message)) : request.resolve(message.result);
    };
    return {
        call(method, params = {}) {
            return new Promise((resolve, reject) => {
                const id = ++sequence;
                pending.set(id, {resolve, reject});
                socket.send(JSON.stringify({id, method, params}));
            });
        },
        close() { socket.close(); }
    };
}

async function inspect(cdp, url, type) {
    await cdp.call('Page.navigate', {url});
    await wait(1800);
    const response = await cdp.call('Runtime.evaluate', {
        returnByValue: true,
        expression: `(() => {
            const style = [...document.styleSheets].find(sheet => sheet.href?.includes('/assets/css/style.css'));
            const header = document.querySelector('.site-header');
            const footer = document.querySelector('.site-footer');
            const menuHome = document.querySelector('.main-menu a');
            const result = {
                title: document.title,
                styleLoaded: Boolean(style),
                styleHref: style?.href || '',
                mainScripts: document.querySelectorAll('script[src*="assets/js/main.js"]').length,
                hotelSearchScripts: document.querySelectorAll('script[src*="hotel-search-route"]').length,
                headerHeight: header?.getBoundingClientRect().height || 0,
                footerDisplay: footer ? getComputedStyle(footer).display : 'missing',
                footerBackground: footer ? getComputedStyle(footer).backgroundColor : '',
                homeHref: menuHome?.href || '',
                themeLoaded: [...document.styleSheets].some(sheet => sheet.href?.includes('content-gofly-theme-v1.css'))
            };
            if (${JSON.stringify(type)} === 'hotel') {
                const button = document.querySelector('[data-hotel-book]');
                button?.click();
                result.modalOpen = document.querySelector('[data-hotel-modal]')?.classList.contains('open') || false;
                result.primaryColour = button ? getComputedStyle(button).backgroundColor : '';
            } else {
                result.blogGrid = Boolean(document.querySelector('.gf-blog-grid'));
                result.primaryColour = getComputedStyle(document.querySelector('.gf-blog-search button')).backgroundColor;
            }
            return result;
        })()`
    });
    const result = response.result.value;
    if (!result.styleLoaded || !result.themeLoaded || result.mainScripts !== 1 || result.headerHeight < 80 ||
        result.footerDisplay === 'missing' || !result.homeHref.endsWith('/index.php') ||
        !result.primaryColour.includes('31, 131, 248') ||
        (type === 'hotel' && !result.modalOpen) || (type === 'blog' && !result.blogGrid) ||
        (type === 'blog' && result.hotelSearchScripts !== 0)) {
        throw new Error(`${url}: ${JSON.stringify(result)}`);
    }
    console.log(`PASS ${type}: header=${Math.round(result.headerHeight)}px footer=${result.footerDisplay} colour=${result.primaryColour}`);
}

async function main() {
    const cdp = await connect();
    await cdp.call('Page.enable');
    await cdp.call('Runtime.enable');
    await inspect(cdp, 'http://localhost/hotel/', 'hotel');
    await inspect(cdp, 'http://localhost/blog/chandra-taal-lake/', 'blog');
    cdp.close();
}

main().catch(error => {
    console.error('FAIL', error.message);
    process.exitCode = 1;
});
