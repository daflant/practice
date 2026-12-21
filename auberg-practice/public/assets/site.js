'use strict';

const menu = document.querySelector('.menu');
const nav = document.querySelector('#nav');
function toggleMenu(open) {
    menu.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('open', open);
}
menu.addEventListener('click', () => toggleMenu(!nav.classList.contains('open')));
nav.addEventListener('click', () => toggleMenu(false));
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && nav.classList.contains('open')) {
        toggleMenu(false);
        menu.focus();
    }
});

const gallery = document.querySelector('.gallery');
const scene = document.querySelector('#scene');
const slides = [
    ['studio', scene.alt, scene.title],
    ['lexus', 'Синий кроссовер в освещённом боксе рядом с зоной ожидания', 'Рабочая зона Auberg'],
    ['team', 'Два мастера работают с кузовом чёрного внедорожника', 'Команда за работой'],
];
let active = 0;
gallery.hidden = false;
gallery.querySelectorAll('button').forEach(button => {
    button.addEventListener('click', () => {
        active = (active + Number(button.dataset.step) + slides.length) % slides.length;
        const [file, alt, title] = slides[active];
        document.querySelector('.hero source').srcset = 'assets/img/' + file + '-small.webp';
        scene.src = 'assets/img/' + file + '.webp';
        scene.alt = alt;
        scene.title = title;
        document.querySelector('#slide').textContent = String(active + 1).padStart(2, '0');
    });
});

const filters = document.querySelector('.filters');
const cards = document.querySelectorAll('.card');
filters.hidden = false;
filters.querySelectorAll('button').forEach(button => {
    button.addEventListener('click', () => {
        filters.querySelectorAll('button').forEach(b => b.setAttribute('aria-pressed', String(b === button)));
        cards.forEach(card => {
            const filter = button.dataset.filter;
            card.hidden = filter !== 'all' && card.dataset.category !== filter;
        });
    });
});

document.querySelectorAll('[data-select]').forEach(link => {
    link.addEventListener('click', () => {
        document.querySelector('[name="service"]').value = link.dataset.select;
        document.querySelector('[name="name"]').focus({preventScroll: true});
    });
});
