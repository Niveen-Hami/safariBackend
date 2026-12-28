const button = document.querySelector('[data-menu-button]');
const menu = document.getElementById('menu');

function toggle(open) {
    menu.classList.toggle('open', open);
    button.setAttribute('aria-expanded', open);
}

button?.addEventListener('click', () => toggle(!menu.classList.contains('open')));

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu?.classList.contains('open')) {
        toggle(false);
        button.focus();
    }
});

document.querySelectorAll('[data-autosubmit]').forEach((form) => {
    form.addEventListener('change', (event) => {
        if (event.target.type !== 'search') form.requestSubmit();
    });
});
