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
