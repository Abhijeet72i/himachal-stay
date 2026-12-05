const endpoint = 'http://127.0.0.1:9223';

async function sleep(ms) {
    await new Promise(resolve => setTimeout(resolve, ms));
}

async function connect() {
    const pages = await fetch(`${endpoint}/json/list`).then(response => response.json());
    const page = pages.find(item => item.type === 'page');
    if (!page) throw new Error('No browser page target found.');
    const socket = new WebSocket(page.webSocketDebuggerUrl);
    await new Promise((resolve, reject) => {
        socket.onopen = resolve;
        socket.onerror = reject;
    });
    let id = 0;
    const pending = new Map();
    socket.onmessage = event => {
        const message = JSON.parse(event.data);
        if (!message.id || !pending.has(message.id)) return;
        const {resolve, reject} = pending.get(message.id);
        pending.delete(message.id);
        message.error ? reject(new Error(message.error.message)) : resolve(message.result);
    };
    return {
        send(method, params = {}) {
            return new Promise((resolve, reject) => {
                const requestId = ++id;
                pending.set(requestId, {resolve, reject});
                socket.send(JSON.stringify({id: requestId, method, params}));
            });
        },
        close() { socket.close(); }
    };
}

async function evaluate(client, expression, userGesture = false) {
    const result = await client.send('Runtime.evaluate', {
        expression,
        awaitPromise: true,
        returnByValue: true,
        userGesture
    });
    if (result.exceptionDetails) throw new Error(result.exceptionDetails.text);
    return result.result.value;
}

async function inspect(client, url, minimumCount) {
    await client.send('Page.navigate', {url});
    await sleep(1300);
    const state = await evaluate(client, `(() => {
        const inputs = [...document.querySelectorAll('input[type="date"],input[type="datetime-local"]')];
        return {
            title: document.title,
            count: inputs.length,
            ready: inputs.filter(input => input.classList.contains('hs-calendar-ready')).length,
            enabled: inputs.filter(input => !input.disabled && !input.readOnly).length,
            minimums: inputs.map(input => input.min),
            values: inputs.map(input => input.value)
        };
    })()`);
    if (state.count < minimumCount) throw new Error(`${url}: expected ${minimumCount} date fields, found ${state.count}`);
    if (state.ready !== state.count || state.enabled !== state.count) {
        throw new Error(`${url}: not all date fields are initialized (${JSON.stringify(state)})`);
    }
    if (state.minimums.some(value => !value)) throw new Error(`${url}: a date field has no future minimum`);
    const picker = await evaluate(client, `(() => {
        const input = document.querySelector('input[type="date"],input[type="datetime-local"]');
        if (!input || typeof input.showPicker !== 'function') return 'native-fallback';
        try { input.showPicker(); return 'opened'; } catch (error) { return error.name + ': ' + error.message; }
    })()`, true);
    if (!['opened', 'native-fallback'].includes(picker)) throw new Error(`${url}: picker failed: ${picker}`);
    return {...state, picker};
}

async function main() {
    const client = await connect();
    await client.send('Page.enable');
    await client.send('Runtime.enable');
    const checks = [
        ['http://localhost/', 5],
        ['http://localhost/book-online.php?service=hotel', 2],
        ['http://localhost/book-online.php?service=taxi', 1],
        ['http://localhost/book-online.php?service=rental', 2],
        ['http://localhost/custom-himachal-itinerary', 1],
        ['http://localhost/tour-details.php?tour=shimla-manali-tour-package', 1],
        ['http://localhost/tour-category.php?cat=taxi-booking', 1]
    ];
    for (const [url, count] of checks) {
        const result = await inspect(client, url, count);
        console.log(`PASS ${url} fields=${result.count} ready=${result.ready} picker=${result.picker}`);
    }
    client.close();
}

main().catch(error => {
    console.error('FAIL', error.message);
    process.exitCode = 1;
});

