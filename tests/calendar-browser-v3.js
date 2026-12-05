const fs = require('fs');
const path = require('path');

const source = fs.readFileSync(path.join(__dirname, 'calendar-browser-v2.js'), 'utf8')
    .replace(
        "const text = typeof event.data === 'string' ? event.data : await event.data.text();",
        "const text = typeof event.data === 'string' ? event.data : Buffer.from(event.data).toString('utf8');"
    );

eval(source);

