const endpoint = 'http://127.0.0.1:9223';
const wait = ms => new Promise(resolve => setTimeout(resolve, ms));

async function main() {
    const targets = await fetch(`${endpoint}/json/list`).then(response => response.json());
    const target = targets.find(item => item.type === 'page');
    if (!target) throw new Error('No browser page found.');
    const ws = new WebSocket(target.webSocketDebuggerUrl);
    await new Promise((resolve, reject) => { ws.onopen = resolve; ws.onerror = reject; });
    let id = 0;
    const pending = new Map();
    ws.onmessage = async event => {
        const message = JSON.parse(typeof event.data === 'string' ? event.data : await event.data.text());
        if (!message.id || !pending.has(message.id)) return;
        const call = pending.get(message.id);
        pending.delete(message.id);
        message.error ? call.reject(new Error(message.error.message)) : call.resolve(message.result);
    };
    const call = (method, params = {}) => new Promise((resolve, reject) => {
        const requestId = ++id;
        pending.set(requestId, {resolve, reject});
        ws.send(JSON.stringify({id: requestId, method, params}));
    });
    await call('Page.enable');
    await call('Runtime.enable');
    await call('Page.navigate', {url: 'http://localhost/'});
    await wait(1800);
    const response = await call('Runtime.evaluate', {
        returnByValue: true,
        expression: `(() => {
            document.querySelector('[data-booking-tab="taxi"]')?.click();
            const app = document.querySelector('.hs-taxi-app');
            const fields = [...document.querySelectorAll('.hs-taxi-fields > label')];
            const rects = fields.map(field => {
                const box = field.getBoundingClientRect();
                return {left:box.left,right:box.right,top:box.top,bottom:box.bottom,width:box.width};
            });
            const overlaps = [];
            for (let i=0;i<rects.length;i++) for (let j=i+1;j<rects.length;j++) {
                const a=rects[i], b=rects[j];
                if (a.left < b.right && a.right > b.left && a.top < b.bottom && a.bottom > b.top) overlaps.push([i,j]);
            }
            return {app:Boolean(app), fields:fields.length, overlaps, viewport:innerWidth, rects};
        })()`
    });
    const result = response.result.value;
    ws.close();
    if (!result.app || result.fields < 3 || result.overlaps.length) {
        throw new Error(JSON.stringify(result));
    }
    console.log(`PASS taxi layout: ${result.fields} fields, 0 overlaps, viewport ${result.viewport}px`);
}

main().catch(error => {
    console.error('FAIL', error.message);
    process.exitCode = 1;
});
