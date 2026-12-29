import {
    BoxGeometry, Color, InstancedBufferAttribute, InstancedBufferGeometry, Mesh, PerspectiveCamera, Plane,
    Raycaster, Scene, ShaderMaterial, Vector2, Vector3, WebGLRenderer,
} from 'three';
import { dashboard, message, system, website } from './shapes.js';

/*
 * One set of tiles tells the whole page: a wave, then a website, a system, a dashboard and a message.
 * Everything is a single instanced draw call and the flight between shapes is worked out on the GPU.
 */
const vertexShader = /* glsl */ `
    attribute vec4 aFrom;
    attribute vec3 aFromSize;
    attribute vec4 aTo;
    attribute vec3 aToSize;
    attribute vec2 aGrid;
    attribute vec4 aSeed;

    uniform float uTime, uMix, uFromWave, uToWave, uIntro, uPush, uColumns;
    uniform vec3 uPointer;

    varying vec3 vNormal;
    varying vec3 vView;
    varying vec2 vUv;
    varying float vTone;
    varying float vGlow;

    mat2 spin(float a) { float s = sin(a), c = cos(a); return mat2(c, s, -s, c); }

    void wave(out vec3 p, out vec3 size, out float tone, out vec2 turn) {
        float x = (aGrid.x - 0.5) * 2.0;
        float across = (aGrid.y - 0.5) * 1.75;
        float t = uTime;
        float twist = x * 2.1 + sin(t * 0.17) * 0.5 + 0.7;
        float spread = 0.55 + 0.45 * sin(x * 1.7 + 0.9);
        float a = x * 2.3 + t * 0.32;
        float b = x * 4.1 - t * 0.21;
        p = vec3(
            x * 6.2,
            sin(a) * 0.62 + sin(b) * 0.16 + across * cos(twist) * spread,
            across * sin(twist) * spread + cos(x * 1.9 + t * 0.2) * 0.5
        );
        float ends = smoothstep(0.0, 0.12, aGrid.x) * smoothstep(1.0, 0.88, aGrid.x);
        size = vec3(12.4 / uColumns * 0.8, 1.75 / 9.0 * spread * 0.8, 0.035) * ends;
        turn = vec2(twist, (cos(a) * 1.426 + cos(b) * 0.656) / 6.2);
        tone = 0.28 + 0.75 * pow(0.5 + 0.5 * sin(x * 5.0 - t * 0.7 + aGrid.y * 1.4), 3.0) + 0.12 * aSeed.w;
    }

    void main() {
        vec3 wp, ws; float wt; vec2 turn;
        wave(wp, ws, wt, turn);

        // Tiles leave one after the other, so a shape comes apart and builds up instead of sliding.
        float k = smoothstep(aSeed.x * 0.45, aSeed.x * 0.45 + 0.55, uMix);
        float flight = sin(k * 3.14159);

        vec3 pos = mix(mix(aFrom.xyz, wp, uFromWave), mix(aTo.xyz, wp, uToWave), k);
        vec3 size = mix(mix(aFromSize, ws, uFromWave), mix(aToSize, ws, uToWave), k);
        float tone = mix(mix(aFrom.w, wt, uFromWave), mix(aTo.w, wt, uToWave), k);
        vec2 rest = turn * mix(uFromWave, uToWave, k);

        pos += flight * (aSeed.yzw - 0.5) * vec3(3.4, 3.0, 3.6);
        pos.xy = spin(flight * 0.5 * (aSeed.y - 0.5)) * pos.xy;

        float arrive = smoothstep(aSeed.x * 0.5, aSeed.x * 0.5 + 0.5, uIntro);
        pos = mix((aSeed.yzw - 0.5) * vec3(17.0, 10.0, 9.0), pos, arrive);
        size *= smoothstep(0.0, 0.25, uIntro);
        float tumble = (flight + 1.0 - arrive) * (aSeed.z - 0.5) * 7.0;

        // The pointer parts the tiles like water.
        vec3 away = pos - uPointer;
        float near = exp(-dot(away.xy, away.xy) * 1.5) * uPush;
        pos += vec3(normalize(away.xy + 0.0001) * 0.38, 0.75) * near;
        tumble += near * (aSeed.y - 0.5) * 2.6;

        vec3 p = position * size;
        vec3 n = normal;
        p.yz = spin(rest.x + tumble) * p.yz; n.yz = spin(rest.x + tumble) * n.yz;
        p.xz = spin(tumble * 0.7) * p.xz; n.xz = spin(tumble * 0.7) * n.xz;
        p.xy = spin(rest.y) * p.xy; n.xy = spin(rest.y) * n.xy;

        vec4 view = modelViewMatrix * vec4(p + pos, 1.0);
        vNormal = normalMatrix * n;
        vView = -view.xyz;
        vUv = uv;
        float pulse = step(1.9, tone);
        vTone = mix(tone, tone - 1.5, pulse);
        vGlow = pulse * pow(0.5 + 0.5 * sin(uTime * 2.6 - length(pos.xy) * 3.2), 4.0) + near * 0.5;
        gl_Position = projectionMatrix * view;
    }
`;

const fragmentShader = /* glsl */ `
    uniform vec3 uPanel, uDeep, uBright, uWhite;
    varying vec3 vNormal;
    varying vec3 vView;
    varying vec2 vUv;
    varying float vTone;
    varying float vGlow;

    void main() {
        vec3 n = normalize(vNormal);
        vec3 v = normalize(vView);
        vec3 l = normalize(vec3(-0.35, 0.75, 0.75));
        if (dot(n, v) < 0.0) n = -n;

        float t = vTone + vGlow;
        vec3 colour = mix(uPanel, uDeep, smoothstep(0.0, 0.5, t));
        colour = mix(colour, uBright, smoothstep(0.5, 1.0, t));
        colour = mix(colour, uWhite, smoothstep(1.0, 1.5, t));

        float light = 0.42 + 0.68 * max(dot(n, l), 0.0);
        float shine = pow(max(dot(n, normalize(l + v)), 0.0), 38.0) * 0.45;
        float rim = pow(1.0 - max(dot(n, v), 0.0), 3.0) * 0.3;
        vec2 e = min(vUv, 1.0 - vUv);
        float bevel = (1.0 - smoothstep(0.0, 0.07, min(e.x, e.y))) * 0.12;
        colour = colour * light + uBright * (shine + rim + bevel * smoothstep(0.0, 0.3, t));

        // Far tiles sink into the page.
        colour = mix(colour, uPanel * 0.35, smoothstep(8.5, 13.0, length(vView)));
        gl_FragColor = vec4(colour, 1.0);
        #include <colorspace_fragment>
    }
`;

const SHAPES = { website, system, dashboard, message };
const damp = (from, to, speed, delta) => from + (to - from) * (1 - Math.exp(-speed * delta));
const ease = (t) => t * t * (3 - 2 * t);

export function mountScene(host, calm) {
    const small = innerWidth < 768;
    const renderer = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    const canvas = renderer.domElement;
    host.append(canvas);

    /* Tiles */
    const rows = 9;
    const columns = small ? 84 : 124;
    const count = rows * columns;
    const geometry = new InstancedBufferGeometry();
    const cube = new BoxGeometry(1, 1, 1);
    geometry.index = cube.index;
    for (const name of ['position', 'normal', 'uv']) geometry.setAttribute(name, cube.attributes[name]);
    geometry.instanceCount = count;

    const grid = new Float32Array(count * 2);
    const seed = new Float32Array(count * 4);
    for (let i = 0; i < count; i++) {
        grid.set([Math.floor(i / rows) / (columns - 1), (i % rows) / (rows - 1)], i * 2);
        seed.set([Math.random(), Math.random(), Math.random(), Math.random()], i * 4);
    }
    geometry.setAttribute('aGrid', new InstancedBufferAttribute(grid, 2));
    geometry.setAttribute('aSeed', new InstancedBufferAttribute(seed, 4));

    const bake = (tiles) => {
        const place = new Float32Array(count * 4);
        const size = new Float32Array(count * 3);
        // Neighbours in the wave stay roughly neighbours in the shape, which keeps the flight readable.
        tiles.sort((a, b) => a.x - b.x || a.y - b.y);
        for (let i = 0; i < count; i++) {
            const at = Math.floor((i / count) * tiles.length);
            const tile = tiles[at];
            const spare = i > 0 && at === Math.floor(((i - 1) / count) * tiles.length);
            place.set([tile.x, tile.y, tile.z, tile.tone], i * 4);
            if (!spare) size.set([tile.w, tile.h, tile.d], i * 3);
        }
        return { place: new InstancedBufferAttribute(place, 4), size: new InstancedBufferAttribute(size, 3) };
    };

    /* One stop for each marked part of the page */
    const stops = [...document.querySelectorAll('[data-stop]')].map((element) => ({
        element,
        wave: element.dataset.stop === 'wave',
        shape: bake((SHAPES[element.dataset.stop] ?? website)(count)),
        end: element.dataset.stop === 'message',
        tilt: { website: [-0.06, 0.5], system: [-0.38, 0.3], dashboard: [-0.1, 0.55], message: [0, 0] }[element.dataset.stop] ?? [0, 0],
    }));

    const css = getComputedStyle(document.documentElement);
    const brand = (name, fallback) => new Color(`rgb(${(css.getPropertyValue(name).trim() || fallback).split(/\s+/).join(',')})`);
    const uniforms = {
        uTime: { value: 6 }, uMix: { value: 0 }, uFromWave: { value: 1 }, uToWave: { value: 0 },
        uIntro: { value: calm.matches ? 1 : 0 }, uPush: { value: 0 }, uColumns: { value: columns }, uPointer: { value: new Vector3(99, 99, 0) },
        uPanel: { value: new Color('#12382a') }, uDeep: { value: brand('--c-primary', '16 199 106') },
        uBright: { value: brand('--c-accent', '124 245 181') }, uWhite: { value: new Color('#F4F7F5') },
    };
    const mesh = new Mesh(geometry, new ShaderMaterial({ uniforms, vertexShader, fragmentShader }));
    mesh.frustumCulled = false;
    const scene = new Scene();
    scene.add(mesh);
    const camera = new PerspectiveCamera(38, 1, 0.1, 50);
    camera.position.z = 8;

    let leg = -1;
    const setLeg = (index) => {
        if (index === leg) return;
        leg = index;
        const [from, to] = [stops[index], stops[index + 1]];
        geometry.setAttribute('aFrom', from.shape.place);
        geometry.setAttribute('aFromSize', from.shape.size);
        geometry.setAttribute('aTo', to.shape.place);
        geometry.setAttribute('aToSize', to.shape.size);
        uniforms.uFromWave.value = +from.wave;
        uniforms.uToWave.value = +to.wave;
    };

    /* Size. The resolution drops by itself when the graphics chip cannot keep up. */
    const view = { w: 1, h: 1, narrow: false };
    let ratio = Math.min(devicePixelRatio, small ? 1.75 : 1.5);
    let centres = [];
    const resize = () => {
        const { clientWidth: w, clientHeight: h } = host;
        if (!w || !h) return;
        renderer.setPixelRatio(ratio);
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        view.h = Math.tan((camera.fov * Math.PI) / 360) * camera.position.z;
        view.w = view.h * camera.aspect;
        view.narrow = w < 1024;
        centres = stops.map(({ element }) => {
            const box = element.getBoundingClientRect();
            return box.top + scrollY + box.height / 2;
        });
    };

    const pose = (stop) => {
        const { w, h, narrow } = view;
        if (stop.wave) return narrow ? [0, -h * 0.5, 0.72, 0, 0, 0.1] : [-w * 0.2, -1.15, 1, 0, 0, -0.22];
        if (stop.end) return [0, h * 0.42, Math.min(0.62, (w * 1.5) / 5), 0, 0, 0];
        const scale = narrow ? Math.min((w * 1.62) / 5.4, 0.8) : Math.min((w * 0.84) / 5.4, 0.98);
        return narrow ? [0, h * 0.36, scale, ...stop.tilt, 0] : [-w * 0.44, 0, scale, ...stop.tilt, 0];
    };

    /* Pointer */
    const pointer = new Vector2();
    const target = new Vector2();
    const caster = new Raycaster();
    const ground = new Plane(new Vector3(0, 0, 1), 0);
    const hit = new Vector3();
    let push = 0;
    addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse' || calm.matches) return;
        target.set((event.clientX / innerWidth) * 2 - 1, 1 - (event.clientY / innerHeight) * 2);
        push = 1;
    }, { passive: true });
    document.documentElement.addEventListener('pointerleave', () => { push = 0; });

    let stage = null;
    const place = (delta) => {
        const middle = scrollY + innerHeight / 2;
        let next = 0;
        while (next < centres.length - 2 && middle > centres[next + 1]) next++;
        const span = centres[next + 1] - centres[next] || 1;
        const goal = next + Math.min(Math.max((middle - centres[next]) / span, 0), 1);
        stage = stage === null || calm.matches ? goal : damp(stage, goal, 7, delta);

        const index = Math.min(Math.floor(stage), stops.length - 2);
        const part = stage - index;
        // Each shape holds still while its text is being read.
        const mix = calm.matches ? Math.round(part) : Math.min(Math.max((part - 0.2) / 0.6, 0), 1);
        setLeg(index);
        uniforms.uMix.value = mix;

        const [a, b, k] = [pose(stops[index]), pose(stops[index + 1]), ease(mix)];
        const [x, y, scale, rx, ry, rz] = a.map((value, i) => value + (b[i] - value) * k);
        const t = uniforms.uTime.value;
        const still = +(uniforms.uFromWave.value * (1 - k));
        const sway = (1 - still) * (calm.matches ? 0 : 1);
        mesh.position.set(x, y + Math.sin(t * 0.7) * 0.05 * sway, 0);
        mesh.scale.setScalar(scale);
        mesh.rotation.set(rx - pointer.y * 0.12, ry + Math.sin(t * 0.45) * 0.1 * sway + pointer.x * 0.18, rz);
    };

    let frame = 0;
    let last = 0;
    /* Draws fewer pixels when that really makes frames faster. Some screens are simply capped at 30. */
    const budget = { frames: 0, time: 0, before: 0, settled: false };
    const adapt = (real) => {
        if (budget.settled || real > 0.25 || uniforms.uIntro.value < 1) return;
        budget.time += real;
        if (++budget.frames < 45) return;
        const average = budget.time / budget.frames;
        budget.frames = budget.time = 0;
        if (budget.before && average > budget.before * 0.88) {
            ratio = Math.min(ratio / 0.75, devicePixelRatio, 1.5);
            budget.settled = true;
        } else if (average > 0.021 && ratio > 0.7) {
            budget.before = average;
            ratio *= 0.75;
        } else {
            budget.settled = true;
            return;
        }
        resize();
    };
    const tick = (now) => {
        frame = requestAnimationFrame(tick);
        const real = (now - last) / 1000;
        const delta = Math.min(real, 0.05);
        last = now;

        uniforms.uTime.value += delta;
        uniforms.uIntro.value = Math.min(uniforms.uIntro.value + delta / 2.2, 1);
        pointer.x = damp(pointer.x, target.x, 5, delta);
        pointer.y = damp(pointer.y, target.y, 5, delta);
        uniforms.uPush.value = damp(uniforms.uPush.value, push, 4, delta);
        place(delta);
        if (push) {
            mesh.updateMatrixWorld();
            caster.setFromCamera(pointer, camera);
            if (caster.ray.intersectPlane(ground, hit)) uniforms.uPointer.value.copy(mesh.worldToLocal(hit));
        }
        renderer.render(scene, camera);

        adapt(real);
    };

    let covered = false;
    const update = () => {
        const run = !document.hidden && !calm.matches && !covered;
        if (run && !frame) {
            last = performance.now();
            frame = requestAnimationFrame(tick);
        } else if (!run && frame) {
            cancelAnimationFrame(frame);
            frame = 0;
        }
        if (calm.matches) {
            uniforms.uIntro.value = 1;
            place(0);
            renderer.render(scene, camera);
        }
    };

    // Rests while the page covers it completely.
    const open = new Set();
    const watcher = new IntersectionObserver((entries) => {
        for (const entry of entries) entry.isIntersecting ? open.add(entry.target) : open.delete(entry.target);
        covered = open.size === 0;
        update();
    });
    stops.forEach(({ element }) => watcher.observe(element));

    const measure = new ResizeObserver(() => { resize(); update(); });
    measure.observe(host);
    measure.observe(document.body);
    document.addEventListener('visibilitychange', update);
    calm.addEventListener('change', update);
    addEventListener('scroll', () => calm.matches && update(), { passive: true });
    canvas.addEventListener('webglcontextlost', () => {
        cancelAnimationFrame(frame);
        document.documentElement.classList.remove('has-scene');
    });

    resize();
    update();
    requestAnimationFrame(() => host.classList.add('is-ready'));
}
