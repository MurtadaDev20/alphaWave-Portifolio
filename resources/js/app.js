const calm = matchMedia('(prefers-reduced-motion: reduce)');

/* Content fades in as it is reached. Without this script everything is simply visible. */
function reveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length || calm.matches || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            entry.target.classList.remove('is-waiting');
            observer.unobserve(entry.target);
        }
    }, { rootMargin: '0px 0px -12% 0px' });

    for (const item of items) {
        if (item.getBoundingClientRect().top < innerHeight * 0.88) continue; // already on screen, never hide it
        item.classList.add('is-waiting');
        observer.observe(item);
    }
}

/* The 3D scene of the home page. three.js is large, so it loads only there, after the page is ready. */
function scene() {
    const host = document.querySelector('[data-scene]');
    if (!host || navigator.connection?.saveData) return;
    if (!document.createElement('canvas').getContext('webgl2')) return;

    const root = document.documentElement;
    root.classList.add('has-scene'); // makes room for the shapes before the first paint
    const start = () => import('./scene.js')
        .then(({ mountScene }) => mountScene(host, calm))
        .catch(() => root.classList.remove('has-scene'));
    document.readyState === 'complete' ? start() : addEventListener('load', start, { once: true });
}

scene();
reveal();
