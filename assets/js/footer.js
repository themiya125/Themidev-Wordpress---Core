/* Footer: newsletter validation + back to top */
(function () {
  var i18n = window.themidevFooter || {
    invalid: 'Please enter a valid email address.',
    success: 'Thanks for subscribing! Check your inbox.'
  };

  /* ---------- Newsletter ---------- */
  var form = document.querySelector('.footer .footer__news-form');

  if (form) {
    var input = form.querySelector('.footer__news-input');
    var msg = form.querySelector('.footer__news-msg');
    var isEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    var setMsg = function (text, type) {
      msg.textContent = text;
      msg.classList.remove('is-error', 'is-success');
      if (type) msg.classList.add(type);
    };

    input.addEventListener('input', function () {
      input.removeAttribute('aria-invalid');
      setMsg('', '');
    });

    form.addEventListener('submit', function (e) {
      var value = input.value.trim();

      if (!isEmail.test(value)) {
        e.preventDefault();
        input.setAttribute('aria-invalid', 'true');
        setMsg(i18n.invalid, 'is-error');
        input.focus();
        return;
      }

      // Demo mode (no action URL set in Customizer): show success only.
      if (form.dataset.demo === 'true') {
        e.preventDefault();
        form.reset();
        setMsg(i18n.success, 'is-success');
      }
      // Otherwise the form submits normally to your newsletter provider.
    });
  }

  /* ---------- Back to top ---------- */
  var top = document.querySelector('.footer .footer__top');

  if (top) {
    // Show the floating button after scrolling down a bit.
    var toggleTop = function () {
      top.classList.toggle('is-visible', window.scrollY > 400);
    };
    toggleTop();
    window.addEventListener('scroll', toggleTop, { passive: true });

    top.addEventListener('click', function (e) {
      e.preventDefault();
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    });
  }
})();