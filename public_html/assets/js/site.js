const button = document.querySelector('.menu-btn');
const menu = document.querySelector('#menu');

function setMenu(open) {
  menu.classList.toggle('open', open);
  button.setAttribute('aria-expanded', String(open));
}

button.addEventListener('click', () => setMenu(!menu.classList.contains('open')));
menu.addEventListener('click', (event) => {
  if (event.target.closest('a')) setMenu(false);
});
document.addEventListener('click', (event) => {
  if (!event.target.closest('.top')) setMenu(false);
});
document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && menu.classList.contains('open')) {
    setMenu(false);
    button.focus();
  }
});

const slider = document.querySelector('#project-slider');
const slideNav = document.querySelector('.slide-nav');

if (slider && slideNav) {
  const [prev, next] = slideNav.querySelectorAll('button');
  const update = () => {
    const max = slider.scrollWidth - slider.clientWidth;
    slideNav.hidden = max < 4;
    prev.disabled = slider.scrollLeft < 4;
    next.disabled = slider.scrollLeft > max - 4;
  };
  slideNav.addEventListener('click', (event) => {
    const btn = event.target.closest('button');
    if (!btn) return;
    const card = slider.querySelector('.card');
    const step = card ? card.offsetWidth + parseFloat(getComputedStyle(slider).columnGap) : slider.clientWidth;
    slider.scrollBy({ left: step * Number(btn.dataset.dir) });
  });
  slider.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
  update();
}
