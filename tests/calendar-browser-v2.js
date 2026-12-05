const endpoint = 'http://127.0.0.1:9223';
const wait = ms => new Promise(resolve => setTimeout(resolve, ms));

async function client() {
    const targets = await fetch(`${endpoint}/json/list`).then(response => response.json());
    const target = targets.find(item => item.type === 'page');
    const ws = new WebSocket(target.webSocketDebuggerUrl);
    await new Promise((resolve, reject) => {
        ws.onopen = resolve;
        ws.onerror = reject;
    });
    let sequence = 0;
    const calls = new Map();
    ws.onmessage = async event => {
        const text = typeof event.data === 'string' ? event.data : await event.data.text();
        const message = JSON.parse(text);
        if (!message.id || !calls.has(message.id)) return;
        const call = calls.get(message.id);
        calls.delete(message.id);
        message.error ? call.reject(new Error(message.error.message)) : call.resolve(message.result);
    };
    return {
        call(method, params = {}) {
            return new Promise((resolve, reject) => {
                const id = ++sequence;
                calls.set(id, {resolve, reject});
                ws.send(JSON.stringify({id, method, params}));
            });
        },
        close: () => ws.close()
    };
}

async function value(cdp, expression) {
    const answer = await cdp.call('Runtime.evaluate', {expression, returnByValue: true, awaitPromise: true});
    if (answer.exceptionDetails) throw new Error(answer.exceptionDetails.text);
    return answer.result.value;
}

async function check(cdp, url, expected) {
    await cdp.call('Page.navigate', {url});
    await wait(1100);
    const result = await value(cdp, `(() => {
        const fields = [...document.querySelectorAll('input[type="date"],input[type="datetime-local"]')];
        const first = fields[0];
        const second = fields[1];
        let paired = true;
        if (first && second && first.form === second.form) {
            const future = new Date();
            future.setDate(future.getDate() + 20);
            first.value = future.toISOString().slice(0, 10) + (first.type === 'datetime-local' ? 'T10:00' : '');
            first.dispatchEvent(new Event('change', {bubbles:true}));
            paired = Boolean(second.min && second.min > first.value);
        }
        return {
            title: document.title,
            count: fields.length,
            ready: fields.filter(field => field.classList.contains('hs-calendar-ready')).length,
            enabled: fields.filter(field => !field.disabled && !field.readOnly).length,
            minimums: fields.every(field => Boolean(field.min)),
            pickerSupport: !first || typeof first.showPicker === 'function' || first.type === 'date',
            paired,
            errors: window.__calendarErrors || []
        };
    })()`);
    if (result.count < expected || result.ready !== result.count || result.enabled !== result.count ||
        !result.minimums || !result.pickerSupport || !result.paired) {
        throw new Error(`${url}: ${JSON.stringify(result)}`);
    }
    console.log(`PASS ${url} fields=${result.count} initialized=${result.ready}`);
}

async function main() {
    const cdp = await client();
    await cdp.call('Page.enable');
    await cdp.call('Runtime.enable');
    for (const entry of [
        ['http://localhost/', 5],
        ['http://localhost/book-online.php?service=hotel', 2],
        ['http://localhost/book-online.php?service=taxi', 1],
        ['http://localhost/book-online.php?service=rental', 2],
        ['http://localhost/custom-himachal-itinerary', 1],
        ['http://localhost/tour-details.php?tour=shimla-manali-tour-package', 1],
        ['http://localhost/tour-category.php?cat=taxi-booking', 1]
    ]) await check(cdp, ...entry);
    cdp.close();
}

main().catch(error => {
    console.error('FAIL', error.message);
    process.exitCode = 1;
});

