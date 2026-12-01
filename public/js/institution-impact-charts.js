const customToggle = document.querySelector('#institution-custom-range-toggle');
const customRange = document.querySelector('#institution-custom-range');

customToggle?.addEventListener('click', () => {
    customRange.hidden = !customRange.hidden;
    customToggle.setAttribute('aria-expanded', String(!customRange.hidden));
    if (!customRange.hidden) {
        customRange.querySelector('input[type=date]')?.focus();
    }
});

for (const canvas of document.querySelectorAll('[data-impact-kind]')) {
    const points = JSON.parse(canvas.dataset.points);
    const context = canvas.getContext('2d');
    if (!context) continue;

    const isScore = canvas.dataset.impactKind === 'score';
    const observedPeak = Math.max(0, ...points.flatMap(point => [point.count, point.previous ?? 0]));
    const step = isScore ? 25 : Math.max(1, Math.ceil(observedPeak / 4));
    const maximum = step * 4;
    const draw = () => {
        const {width, height} = canvas.getBoundingClientRect();
        if (!width || !height) return;
        const ratio = window.devicePixelRatio || 1;
        const canvasStyles = getComputedStyle(canvas);
        const chartColor = (property, fallback) => canvasStyles.getPropertyValue(property).trim() || fallback;
        const colors = {
            label: chartColor('--inst-chart-label', '#485075'),
            grid: chartColor('--inst-chart-grid', '#eceef6'),
            line: chartColor('--inst-chart-line', '#4615c4'),
            comparison: chartColor('--inst-chart-comparison', '#929bb5'),
        };
        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);
        context.scale(ratio, ratio);

        const left = 35;
        const right = width - 14;
        const top = 13;
        const bottom = height - 25;
        const x = index => points.length > 1 ? left + index * (right - left) / (points.length - 1) : (left + right) / 2;
        const y = value => bottom - value * (bottom - top) / maximum;

        context.font = '11px DM Sans, sans-serif';
        context.fillStyle = colors.label;
        context.textBaseline = 'middle';
        context.textAlign = 'right';
        for (let value = 0; value <= maximum; value += step) {
            context.beginPath();
            context.strokeStyle = colors.grid;
            context.moveTo(left, y(value));
            context.lineTo(right, y(value));
            context.stroke();
            context.fillText(isScore ? value + '%' : String(value), left - 6, y(value));
        }

        context.textAlign = 'center';
        const labelCount = Math.min(points.length, Math.max(2, Math.floor((right - left) / 58)));
        const labels = new Set();
        for (let index = 0; index < labelCount; index++) {
            labels.add(labelCount === 1 ? 0 : Math.round(index * (points.length - 1) / (labelCount - 1)));
        }
        for (const index of labels) {
            context.fillText(points[index].label, Math.min(width - 21, Math.max(22, x(index))), height - 10);
        }

        const line = (key, color, dash = []) => {
            const segments = [];
            let segment = [];
            points.forEach((point, index) => {
                if (point[key] === null) {
                    if (segment.length) segments.push(segment);
                    segment = [];
                } else {
                    segment.push([x(index), y(point[key])]);
                }
            });
            if (segment.length) segments.push(segment);

            for (const coordinates of segments) {
                if (isScore && coordinates.length > 1) {
                    const gradient = context.createLinearGradient(0, top, 0, bottom);
                    gradient.addColorStop(0, '#6426d745');
                    gradient.addColorStop(1, '#6426d707');
                    context.beginPath();
                    context.moveTo(coordinates[0][0], bottom);
                    for (const [horizontal, vertical] of coordinates) context.lineTo(horizontal, vertical);
                    context.lineTo(coordinates.at(-1)[0], bottom);
                    context.closePath();
                    context.fillStyle = gradient;
                    context.fill();
                }
                context.beginPath();
                context.moveTo(...coordinates[0]);
                for (const coordinate of coordinates.slice(1)) context.lineTo(...coordinate);
                context.lineWidth = 2;
                context.strokeStyle = color;
                context.setLineDash(dash);
                context.stroke();
                context.setLineDash([]);
                if (points.length <= 52 || coordinates.length === 1) {
                    context.fillStyle = color;
                    for (const [horizontal, vertical] of coordinates) {
                        context.beginPath();
                        context.arc(horizontal, vertical, 2.5, 0, Math.PI * 2);
                        context.fill();
                    }
                }
            }
        };

        if (!isScore) line('previous', colors.comparison, [4, 4]);
        line(isScore ? 'score' : 'count', colors.line);
    };

    new ResizeObserver(draw).observe(canvas);
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', draw);
}
