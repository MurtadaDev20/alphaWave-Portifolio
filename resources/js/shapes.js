/*
 * What the tiles build. A shape is a list of tiles: position, size and tone.
 * Tone: 0 dark panel, 0.5 brand green, 1 mint, 1.5 white. From 2 up the tile also pulses.
 */
const box = (x, y, w, h, tone, z = 0, d = 0.08) => ({ x, y, w, h, tone, z, d });

/* Cuts boxes into roughly square tiles, as small as the budget allows. */
function tile(boxes, budget) {
    let cell = Math.sqrt(boxes.reduce((sum, b) => sum + b.w * b.h, 0) / budget);
    const split = (b) => [Math.max(1, Math.round(b.w / cell)), Math.max(1, Math.round(b.h / cell))];
    while (boxes.reduce((sum, b) => sum + split(b)[0] * split(b)[1], 0) > budget) cell *= 1.02;

    return boxes.flatMap((b) => {
        const [columns, rows] = split(b);
        const w = b.w / columns;
        const h = b.h / rows;
        return Array.from({ length: columns * rows }, (_, i) => ({
            x: b.x - b.w / 2 + w * ((i % columns) + 0.5),
            y: b.y - b.h / 2 + h * (Math.floor(i / columns) + 0.5),
            z: b.z, w: w - 0.022, h: h - 0.022, d: b.d, tone: b.tone,
        }));
    });
}

const path = (from, to, count, tone) => Array.from({ length: count }, (_, i) => {
    const t = (i + 0.5) / count;
    return { x: from[0] + (to[0] - from[0]) * t, y: from[1] + (to[1] - from[1]) * t, z: from[2] + (to[2] - from[2]) * t, w: 0.075, h: 0.075, d: 0.075, tone };
});

/* A web page in its browser window, laid out right to left. */
export const website = (budget) => tile([
    box(0, 0, 5, 3.4, 0, -0.12),
    box(0, 1.52, 5, 0.34, 0.22, 0.02),
    box(-2.25, 1.52, 0.13, 0.13, 1, 0.12), box(-2.02, 1.52, 0.13, 0.13, 0.5, 0.12), box(-1.79, 1.52, 0.13, 0.13, 0.35, 0.12),
    box(0.5, 1.52, 2.6, 0.16, 0.08, 0.12),
    box(-1.2, 0.42, 2.1, 1.35, 0.5, 0.22, 0.14),
    box(1.45, 0.86, 1.6, 0.24, 1.5, 0.22), box(1.65, 0.52, 1.2, 0.24, 1.5, 0.22),
    box(1.5, 0.2, 1.5, 0.1, 0.3, 0.16), box(1.7, 0.03, 1.1, 0.1, 0.3, 0.16),
    box(1.9, -0.27, 0.7, 0.24, 1, 0.3, 0.14),
    box(-1.55, -1.05, 1.35, 0.85, 0.3, 0.2, 0.12), box(0, -1.05, 1.35, 0.85, 0.38, 0.3, 0.12), box(1.55, -1.05, 1.35, 0.85, 0.3, 0.2, 0.12),
], budget);

/* One core with every department plugged into it. */
export function system(budget) {
    const parts = [[-2.05, 1.2, 0.35, 0.3], [0, 1.65, -0.35, 0.5], [2.05, 1.2, 0.35, 0.3], [-2.05, -1.2, 0.35, 0.5], [0, -1.65, -0.35, 0.3], [2.05, -1.2, 0.35, 0.5]];
    const wires = parts.flatMap(([x, y, z]) => path([x * 0.32, y * 0.36, 0.1], [x * 0.78, y * 0.76, z], 9, 2.4));

    return [...wires, ...tile([
        box(0, 0, 1.55, 1.3, 0.5, 0, 0.7),
        box(0, 0.22, 0.95, 0.14, 1.5, 0.42), box(0, -0.02, 0.95, 0.14, 1, 0.42), box(0, -0.26, 0.95, 0.14, 1, 0.42),
        ...parts.flatMap(([x, y, z, tone]) => [
            box(x, y, 1.25, 0.8, tone * 0.7, z, 0.24),
            box(x + 0.15, y + 0.16, 0.8, 0.11, 1.5, z + 0.18), box(x + 0.28, y - 0.06, 0.54, 0.09, 1, z + 0.18),
        ]),
    ], budget - wires.length)];
}

/* The numbers of the business, going up. */
export function dashboard(budget) {
    const heights = [0.55, 0.8, 0.7, 1.15, 1.35, 1.75, 2.2];
    const x = (i) => -1.98 + i * 0.66;
    const top = (i) => -1.35 + heights[i] + 0.32;
    const trend = heights.slice(1).flatMap((_, i) => path([x(i), top(i), 0.42], [x(i + 1), top(i + 1), 0.42], 7, 2.5));

    return [...trend, ...tile([
        box(0, 0, 5, 3.4, 0, -0.3),
        ...heights.map((h, i) => box(x(i), -1.35 + h / 2, 0.42, h, 0.28 + i * 0.12, 0.1, 0.42)),
        box(-1.75, 1.32, 1, 0.34, 0.3, 0), box(-0.55, 1.32, 1, 0.34, 0.3, 0),
        box(-1.75, 1.32, 0.6, 0.1, 1.5, 0.12), box(-0.55, 1.32, 0.6, 0.1, 1.5, 0.12),
    ], budget - trend.length)];
}

/* A chat bubble: the next step is a message. */
export function message(budget) {
    const [w, h, r] = [4.4, 2.5, 0.85];
    const inside = (x, y) => {
        const dx = Math.max(Math.abs(x) - (w / 2 - r), 0);
        const dy = Math.max(Math.abs(y) - (h / 2 - r), 0);
        const tail = y < -h / 2 + 0.3 && y > -h / 2 - 0.62 && x > 0.75 && x < 1.75 + (y + h / 2) * 1.05;
        return Math.hypot(dx, dy) <= r || tail;
    };
    const dots = tile([-1.05, 0, 1.05].map((x) => box(x, 0, 0.44, 0.44, 1.5, 0.3, 0.2)), 27);
    let cell = 0.08;
    let body = [];
    do {
        cell *= 1.04;
        body = [];
        for (let y = -h / 2 - 0.62; y <= h / 2; y += cell) {
            for (let x = -w / 2; x <= w / 2; x += cell) {
                if (inside(x, y)) body.push({ x, y, z: 0, w: cell - 0.022, h: cell - 0.022, d: 0.26, tone: 0.5 + (y / h) * 0.35 });
            }
        }
    } while (body.length > budget - dots.length);

    return [...dots, ...body];
}
