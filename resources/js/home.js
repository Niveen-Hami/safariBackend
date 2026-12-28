// Governorate list and drawn map light up together.
document.querySelectorAll('[data-pairs]').forEach((area) => {
    const items = area.querySelectorAll('[data-pair]');
    const light = (slug) => items.forEach((item) => item.classList.toggle('paired', item.dataset.pair === slug));

    items.forEach((item) => {
        item.addEventListener('pointerenter', () => light(item.dataset.pair));
        item.addEventListener('focus', () => light(item.dataset.pair));
        item.addEventListener('pointerleave', () => light(null));
        item.addEventListener('blur', () => light(null));
    });
});

const season = document.querySelector('[data-season]');

season?.addEventListener('click', (event) => {
    const button = event.target.closest('[data-month]');
    if (!button) return;

    const month = Number(button.dataset.month);
    let shown = 0;

    season.querySelectorAll('[data-month]').forEach((other) => other.setAttribute('aria-pressed', other === button));
    season.querySelectorAll('[data-months]').forEach((item) => {
        item.hidden = !JSON.parse(item.dataset.months).includes(month);
        if (!item.hidden) shown++;
    });

    const title = season.querySelector('[data-season-title]');
    title.textContent = title.dataset.template.replace('%s', button.textContent);
    season.querySelector('[data-season-empty]').hidden = shown > 0;
});
