import { kilometres, locate, round } from './geo';

document.querySelector('[data-distance]')?.addEventListener('click', async ({ currentTarget: button }) => {
    const { lat, lng, template, busy, denied } = button.dataset;
    button.textContent = busy;

    try {
        const here = await locate();
        button.textContent = template.replace('%s', round(kilometres(here, { lat: Number(lat), lng: Number(lng) })));
    } catch {
        button.textContent = denied;
    }
});

document.querySelector('[data-share]')?.addEventListener('click', async ({ currentTarget: button }) => {
    const { share: url, title, done } = button.dataset;

    if (navigator.share) {
        navigator.share({ title, url }).catch(() => {});
        return;
    }

    await navigator.clipboard.writeText(url);
    button.textContent = done;
});

document.querySelectorAll('[data-album]').forEach((album) => {
    const photos = [...album.querySelectorAll('[data-photo]')];
    const rtl = document.documentElement.dir === 'rtl';
    let viewer;
    let current = 0;

    const show = (index) => {
        current = (index + photos.length) % photos.length;
        viewer.querySelector('img').src = photos[current].href;
        viewer.querySelector('img').alt = photos[current].querySelector('img')?.alt ?? '';
        viewer.querySelector('p').textContent = photos[current].dataset.caption;
    };

    const build = () => {
        viewer = document.getElementById('viewer').content.firstElementChild.cloneNode(true);
        document.body.append(viewer);
        viewer.addEventListener('click', ({ target }) => {
            if (target.matches('[data-close]')) viewer.close();
            if (target.matches('[data-step]')) show(current + Number(target.dataset.step));
        });
        viewer.addEventListener('keydown', ({ key }) => {
            if (key === 'ArrowRight') show(current + (rtl ? -1 : 1));
            if (key === 'ArrowLeft') show(current + (rtl ? 1 : -1));
        });
    };

    photos.forEach((photo, index) => photo.addEventListener('click', (event) => {
        event.preventDefault();
        if (!viewer) build();
        show(index);
        viewer.showModal();
    }));

    // YouTube is only contacted once somebody presses play.
    album.querySelectorAll('[data-youtube]').forEach((clip) => clip.addEventListener('click', () => {
        const frame = document.createElement('iframe');
        frame.src = `https://www.youtube-nocookie.com/embed/${clip.dataset.youtube}?autoplay=1`;
        frame.allow = 'autoplay; fullscreen; encrypted-media';
        frame.title = clip.querySelector('img').alt;
        const box = document.createElement('div');
        box.append(frame);
        clip.replaceWith(box);
    }));
});

document.querySelectorAll('[data-confirm]').forEach((form) => form.addEventListener('submit', (event) => {
    if (!confirm(form.dataset.confirm)) event.preventDefault();
}));

const seconds = (file) => new Promise((resolve) => {
    const video = document.createElement('video');
    const done = () => {
        URL.revokeObjectURL(video.src);
        resolve(video.duration || 0);
    };
    video.preload = 'metadata';
    video.onloadedmetadata = done;
    video.onerror = done;
    video.src = URL.createObjectURL(file);
});

document.querySelectorAll('[data-upload]').forEach((form) => {
    const input = form.querySelector('[type="file"]');
    const problem = form.querySelector('[data-problem]');
    const limits = form.dataset;

    const refused = async (file) => {
        const video = file.type.startsWith('video/');
        if (file.size > (video ? limits.videoMb : limits.photoMb) * 1024 * 1024) return true;

        return video && await seconds(file) > Number(limits.seconds) + 1;
    };

    input.addEventListener('change', async () => {
        const bad = (await Promise.all([...input.files].map(refused))).some(Boolean);
        problem.textContent = bad ? limits.refused : '';
        if (bad) input.value = '';
    });

    form.addEventListener('submit', () => {
        const button = form.querySelector('[type="submit"]');
        button.textContent = limits.busy;
        button.disabled = true;
    });
});

document.querySelector('[data-here]')?.addEventListener('click', async ({ currentTarget: button }) => {
    const { busy, done, denied } = button.dataset;
    button.textContent = busy;

    try {
        const here = await locate();
        button.form.elements.latitude.value = here.lat.toFixed(7);
        button.form.elements.longitude.value = here.lng.toFixed(7);
        button.textContent = done;
    } catch {
        button.textContent = denied;
    }
});
