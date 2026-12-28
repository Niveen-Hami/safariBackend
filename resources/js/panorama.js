// The front page shows the sky over Erbil as it is right now.
const LAT = 36.19;
const LNG = 44.01;
const rad = Math.PI / 180;

function sun(date) {
    const start = Date.UTC(date.getUTCFullYear(), 0, 0);
    const day = (date - start) / 86400000;
    const hours = date.getUTCHours() + date.getUTCMinutes() / 60;

    const g = (2 * Math.PI / 365) * (day - 1);
    const declination = 0.006918 - 0.399912 * Math.cos(g) + 0.070257 * Math.sin(g) - 0.006758 * Math.cos(2 * g) + 0.000907 * Math.sin(2 * g);
    const equation = 229.18 * (0.000075 + 0.001868 * Math.cos(g) - 0.032077 * Math.sin(g) - 0.014615 * Math.cos(2 * g) - 0.040849 * Math.sin(2 * g));
    const solarHour = (hours + LNG / 15 + equation / 60 + 24) % 24;
    const angle = (solarHour - 12) * 15 * rad;

    const altitude = Math.asin(
        Math.sin(LAT * rad) * Math.sin(declination) + Math.cos(LAT * rad) * Math.cos(declination) * Math.cos(angle),
    ) / rad;
    const halfDay = Math.acos(-Math.tan(LAT * rad) * Math.tan(declination)) / rad / 15;

    return { altitude, solarHour, halfDay };
}

function phase({ altitude, solarHour }) {
    if (altitude > 9) return 'day';
    if (altitude < -7) return 'night';

    return solarHour < 12 ? 'dawn' : 'dusk';
}

function arc({ solarHour, halfDay }, night) {
    if (!night) return Math.min(1, Math.max(0, (solarHour - 12 + halfDay) / (2 * halfDay)));

    const sinceSunset = (solarHour - 12 - halfDay + 24) % 24;

    return sinceSunset / (24 - 2 * halfDay);
}

const scene = document.querySelector('[data-panorama]');

if (scene) {
    const clock = scene.querySelector('[data-clock]');
    const phases = clock && JSON.parse(clock.dataset.phases);
    const time = new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Baghdad' });

    const paint = () => {
        const now = new Date();
        const position = sun(now);
        const name = phase(position);

        for (const key of ['night', 'dawn', 'day', 'dusk']) scene.classList.toggle(`sky-${key}`, key === name);
        scene.querySelector('.orb').style.setProperty('--arc', arc(position, name === 'night').toFixed(3));
        if (clock) clock.textContent = clock.textContent.trim().replace(/\d\d:\d\d.*$/, `${time.format(now)}, ${phases[name]}`);
    };

    paint();
    setInterval(paint, 60000);

    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const layers = scene.querySelectorAll('[data-depth]');

        addEventListener('scroll', () => {
            if (scrollY > innerHeight) return;
            layers.forEach((layer) => layer.setAttribute('transform', `translate(0 ${(scrollY * 0.12) / layer.dataset.depth})`));
        }, { passive: true });
    }
}
