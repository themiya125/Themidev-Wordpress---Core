/* Header: mobile menu toggle */
(function () {
  var header = document.getElementById('header');
  if (!header) return;

  var toggle = header.querySelector('.header__toggle');
  var overlay = header.querySelector('.header__overlay');
  var links = header.querySelectorAll('.header__nav a');

  function setOpen(open) {
    header.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  }

  toggle.addEventListener('click', function () {
    setOpen(!header.classList.contains('is-open'));
  });

  if (overlay) overlay.addEventListener('click', function () { setOpen(false); });

  links.forEach(function (link) {
    link.addEventListener('click', function () { setOpen(false); });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') setOpen(false);
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 991) setOpen(false);
  });
})();
