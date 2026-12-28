import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import '../css/leaflet.css';
import { kilometres, locate, round } from './geo';

const PIN = `<svg viewBox="0 0 30 42" aria-hidden="true">
    <path class="pin-body" stroke="#fff" stroke-width="1.5" d="M15 1 29 15 15 41 1 15z"/>
    <path class="pin-eye" d="m15 9 6 6-6 6-6-6z"/><path class="pin-dot" d="m15 12.5 2.5 2.5-2.5 2.5-2.5-2.5z"/>
</svg>`;

function createMap(element, options = {}) {
    const map = L.map(element, { scrollWheelZoom: true, ...options });

    map.attributionControl.setPrefix(false);
    L.tileLayer(element.dataset.tiles, {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    return map;
}

function marker(point) {
    return L.marker([point.lat, point.lng], {
        title: point.name,
        alt: point.name,
        riseOnHover: true,
        icon: L.divIcon({
            className: ['pin', point.notice && `pin-${point.notice}`, point.group && 'pin-small'].filter(Boolean).join(' '),
            html: PIN,
            iconSize: [30, 42],
            iconAnchor: [15, 41],
            popupAnchor: [0, -38],
        }),
    });
}

function element(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text) node.textContent = text;

    return node;
}

function card(point, labels) {
    const root = element('div', 'card');

    if (point.photo) {
        const photo = element('img');
        photo.src = point.photo;
        photo.alt = '';
        root.append(photo);
    }

    const body = element('div', 'card-body');
    if (point.notice) body.append(element('span', `notice notice-${point.notice}`, point.noticeLabel));
    body.append(
        element('strong', '', point.name),
        element('p', 'meta', [point.governorate, point.categories].filter(Boolean).join(' · ')),
        element('p', '', point.summary),
    );

    const links = element('div', 'card-links');
    const details = element('a', 'button', labels.details);
    details.href = point.url;
    const directions = element('a', 'link', labels.directions);
    Object.assign(directions, { href: point.directions, target: '_blank', rel: 'nofollow noopener' });
    links.append(details, directions);

    body.append(links);
    root.append(body);

    return root;
}

document.querySelectorAll('[data-mini-map]').forEach((box) => {
    const points = JSON.parse(box.querySelector('script').textContent);
    const map = createMap(box, { scrollWheelZoom: false });

    points.forEach((point) => {
        const pin = marker(point).addTo(map);
        if (points.length > 1) pin.bindPopup(() => card(point, box.dataset));
    });

    if ('route' in box.dataset && points.length > 1) {
        L.polyline(points, { color: getComputedStyle(document.documentElement).getPropertyValue('--button'), weight: 3, dashArray: '10 8' }).addTo(map);
    }

    if (points.length > 1) map.fitBounds(L.latLngBounds(points), { padding: [50, 50] });
    else map.setView(points[0], 13);
});

const atlas = document.querySelector('[data-atlas]');

if (atlas) {
    const box = atlas.querySelector('[data-map]');
    const { lat, lng, zoom } = box.dataset;
    const map = createMap(box).setView([lat, lng], zoom);
    const points = JSON.parse(atlas.querySelector('[data-points]').textContent);
    const list = atlas.querySelector('[data-list]');
    const rows = [...list.children];
    const status = atlas.querySelector('[data-status]');
    const form = atlas.querySelector('[data-filters]');
    const pins = new Map();

    const rowFor = (id) => rows.find((row) => Number(row.dataset.id) === id);
    const light = (id, on) => {
        pins.get(id)?.getElement()?.classList.toggle('lit', on);
        rowFor(id)?.classList.toggle('lit', on);
    };

    points.forEach((point) => {
        const pin = marker(point).addTo(map).bindPopup(() => card(point, box.dataset), { minWidth: 272, maxWidth: 272, autoPanPadding: [16, 24] });
        pin.on('mouseover popupopen', () => light(point.id, true));
        pin.on('mouseout popupclose', () => light(point.id, false));
        pin.on('popupopen', () => rowFor(point.id)?.scrollIntoView({ block: 'nearest', behavior: 'smooth' }));
        pins.set(point.id, pin);
    });

    const fit = () => {
        const shown = points.filter((point) => map.hasLayer(pins.get(point.id)));
        if (shown.length) map.fitBounds(L.latLngBounds(shown), { padding: [60, 60], maxZoom: 12 });
    };

    rows.forEach((row) => {
        const id = Number(row.dataset.id);
        row.addEventListener('pointerenter', () => light(id, true));
        row.addEventListener('pointerleave', () => light(id, false));
    });

    const filter = () => {
        const picked = (name) => [...form.querySelectorAll(`[name="${name}"]:checked`)].map((input) => input.value);
        const types = picked('type');
        const suits = picked('for');
        let visible = 0;

        rows.forEach((row) => {
            const has = (key, value) => row.dataset[key].split(' ').includes(value);
            const match = (!types.length || types.some((type) => has('type', type))) && suits.every((suit) => has('for', suit));
            const pin = pins.get(Number(row.dataset.id));

            row.hidden = !match;
            if (match) visible++;
            if (pin) match ? pin.addTo(map) : pin.remove();
        });

        atlas.querySelector('[data-none]').hidden = visible > 0;
        atlas.querySelector('[data-clear]').hidden = !types.length && !suits.length;
        fit();
    };

    // Restaurants, hotels and the like stay off the map until somebody asks for them.
    const extras = JSON.parse(atlas.querySelector('[data-extras]').textContent)
        .map((point) => ({ group: point.group, pin: marker(point).bindPopup(() => card(point, box.dataset), { minWidth: 272, maxWidth: 272, autoPanPadding: [16, 24] }) }));

    const showExtras = () => extras.forEach(({ group, pin }) => {
        form.querySelector(`[name="extra"][value="${group}"]`).checked ? pin.addTo(map) : pin.remove();
    });

    form.addEventListener('change', ({ target }) => (target.name === 'extra' ? showExtras() : filter()));
    form.addEventListener('reset', () => setTimeout(() => { filter(); showExtras(); }));
    form.addEventListener('submit', (event) => event.preventDefault());

    const near = atlas.querySelector('[data-near]');
    const nearLabel = near.textContent;

    near.addEventListener('click', async () => {
        near.textContent = near.dataset.busy;

        try {
            const here = await locate();
            const distance = new Map(points.map((point) => [point.id, kilometres(here, point)]));

            rows.sort((a, b) => (distance.get(Number(a.dataset.id)) ?? Infinity) - (distance.get(Number(b.dataset.id)) ?? Infinity));
            rows.forEach((row) => {
                const km = distance.get(Number(row.dataset.id));
                const label = row.querySelector('[data-km]');
                label.textContent = km === undefined ? '' : label.dataset.template.replace('%s', round(km));
                list.append(row);
            });

            L.marker(here, { icon: L.divIcon({ className: 'you', iconSize: [18, 18] }), title: box.dataset.you })
                .addTo(map)
                .bindTooltip(box.dataset.you);
            map.fitBounds(L.latLngBounds([here, ...points]), { padding: [50, 50] });

            near.textContent = near.dataset.on;
            near.setAttribute('aria-pressed', 'true');
            near.disabled = true;
            status.textContent = status.dataset.straight;
        } catch {
            near.textContent = nearLabel;
            status.textContent = status.dataset.denied;
        }
    });

    const toggle = atlas.querySelector('[data-switch]');
    toggle.addEventListener('click', () => {
        const showList = atlas.dataset.show === 'map';
        atlas.dataset.show = showList ? 'list' : 'map';
        toggle.textContent = showList ? toggle.dataset.mapLabel : toggle.dataset.listLabel;
    });

    const linked = pins.get(Number(location.hash.replace('#place-', '')));
    if (linked) {
        map.setView(linked.getLatLng(), 12);
        linked.openPopup();
    } else {
        fit();
    }
}
