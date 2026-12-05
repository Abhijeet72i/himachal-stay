document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('earningsChart');
    const data = window.HS_EARNINGS_DATA || [];
    if (!canvas || data.length) return;

    const empty = canvas.parentElement.querySelector('.chart-empty');
    const activePeriod = document.querySelector('.report-tabs .active')?.textContent.trim() || '6 Months';
    const labelsByPeriod = {
        Weekly: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        Monthly: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        '6 Months': ['Month 1', 'Month 2', 'Month 3', 'Month 4', 'Month 5', 'Month 6'],
        Yearly: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
    };
    const labels = labelsByPeriod[activePeriod] || labelsByPeriod['6 Months'];
    const context = canvas.getContext('2d');

    const draw = () => {
        canvas.hidden = false;
        if (empty) empty.hidden = true;

        const ratio = window.devicePixelRatio || 1;
        const width = Math.max(canvas.parentElement.clientWidth, 320);
        const height = 320;
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        canvas.style.width = `${width}px`;
        canvas.style.height = `${height}px`;
        context.setTransform(ratio, 0, 0, ratio, 0, 0);

        const dark = document.body.classList.contains('admin-dark');
        const text = dark ? '#e8f1eb' : '#53685c';
        const grid = dark ? '#34483c' : '#e2eae4';
        const zero = dark ? '#77c99a' : '#1e704c';
        const pad = { left: 62, right: 20, top: 30, bottom: 54 };
        const chartWidth = width - pad.left - pad.right;
        const chartHeight = height - pad.top - pad.bottom;

        context.clearRect(0, 0, width, height);
        context.font = '12px Arial, sans-serif';
        context.fillStyle = text;
        context.strokeStyle = grid;
        context.lineWidth = 1;

        for (let row = 0; row <= 4; row += 1) {
            const y = pad.top + chartHeight * (row / 4);
            context.beginPath();
            context.moveTo(pad.left, y);
            context.lineTo(width - pad.right, y);
            context.stroke();
            if (row === 4) context.fillText('₹0', 18, y + 4);
        }

        const baseline = pad.top + chartHeight;
        context.strokeStyle = zero;
        context.lineWidth = 3;
        context.beginPath();
        labels.forEach((label, index) => {
            const x = pad.left + (labels.length === 1 ? chartWidth / 2 : chartWidth * index / (labels.length - 1));
            if (index === 0) context.moveTo(x, baseline);
            else context.lineTo(x, baseline);
        });
        context.stroke();

        labels.forEach((label, index) => {
            const x = pad.left + (labels.length === 1 ? chartWidth / 2 : chartWidth * index / (labels.length - 1));
            context.fillStyle = zero;
            context.beginPath();
            context.arc(x, baseline, 4, 0, Math.PI * 2);
            context.fill();
            context.fillStyle = text;
            context.textAlign = 'center';
            context.fillText(label, x, height - 25);
        });

        context.textAlign = 'center';
        context.font = '600 13px Arial, sans-serif';
        context.fillStyle = text;
        context.fillText('No paid transactions recorded in this period', pad.left + chartWidth / 2, 17);
        context.textAlign = 'start';
    };

    window.setTimeout(draw, 0);
    window.addEventListener('resize', draw);
    new MutationObserver(draw).observe(document.body, { attributes: true, attributeFilter: ['class'] });
});
