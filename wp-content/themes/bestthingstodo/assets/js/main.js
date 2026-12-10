(() => {
  const menu = document.querySelector('.menu-toggle');
  const nav = document.getElementById('navigation');
  if (!menu || !nav) return;
  const close = () => { nav.classList.remove('open'); menu.setAttribute('aria-expanded', 'false'); };
  menu.addEventListener('click', () => {
    const open = menu.getAttribute('aria-expanded') !== 'true';
    menu.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('open', open);
  });
  nav.addEventListener('click', event => { if (event.target.closest('a')) close(); });
  nav.addEventListener('keydown', event => { if (event.key === 'Escape') { close(); menu.focus(); } });
  const update = () => nav.querySelectorAll('a').forEach(link => {
    const active = link.origin === location.origin && link.pathname === location.pathname && !!link.hash && link.hash === location.hash;
    if (active) link.setAttribute('aria-current', 'location');
    else if (link.getAttribute('aria-current') === 'location') link.removeAttribute('aria-current');
  });
  window.addEventListener('hashchange', update);
  update();
})();
