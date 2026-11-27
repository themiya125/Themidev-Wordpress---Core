/* ==========================================================================
   ThemiDev — Home Page Scripts
   --------------------------------------------------------------------------
   01. Header: sticky state, mobile drawer, active link on scroll
   01b. Header search dialog
   02. Hero: typing words effect
   03. Tech stack: seamless marquee
   04. Reveal on scroll (shared)
   05. Number counters (shared)
   06. Filter tabs (shared: portfolio + code library)
   07. Code library: copy buttons
   08. Testimonials slider
   09. FAQ accordion
   10. Contact form (validation + demo success)
   11. Footer: newsletter + current year
   12. Code Library page: search, filters, sort, view, load more
   13. Single snippet page: tabs, tools, preview, TOC, feedback, comments
   14. Blog page: topic filter, search, pagination, sidebar newsletter
   15. Single post page: code copy, share, TOC, reading progress, comments
   16. Case study page: gallery lightbox, TOC highlight
   ========================================================================== */

// Normally done in <head> (see header.php) so content doesn't flash; kept here as a fallback.
document.documentElement.classList.remove('no-js');
document.documentElement.classList.add('js');

/*
 * Start every feature once. Each one runs on its own, so an error in one
 * (e.g. a missing element on a WordPress page) can't stop the others.
 * Also works when the script is loaded late (async/defer).
 */
function themidevStart() {
  if (window.themidevStarted) return; // the script was included twice
  window.themidevStarted = true;

  [
    initHeader,
    initHeaderSearch,
    initHeroTyping,
    initStackMarquee,
    initReveal,
    initCounters,
    initFilters,
    initCopyButtons,
    initTestimonials,
    initFaq,
    initContactForm,
    initFooter,
    initCodeLibraryPage,
    initSnippetPage,
    initBlogPage,
    initArticlePage,
    initCaseStudy,
  ].forEach((init) => {
    try {
      init();
    } catch (err) {
      // eslint-disable-next-line no-console
      console.error(`[ThemiDev] ${init.name} failed:`, err);
    }
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', themidevStart);
} else {
  themidevStart();
}


/* ==========================================================================
   01. Header
   ========================================================================== */
function initHeader() {
  const header = document.querySelector('.header');
  if (!header) return;

  const toggle = header.querySelector('.header__toggle');
  const nav = header.querySelector('.header__nav');
  const overlay = header.querySelector('.header__overlay');
  const links = header.querySelectorAll('.header__link');
  const mobileQuery = window.matchMedia('(max-width: 991px)');

  /* ---------- Sticky / scrolled state ---------- */
  const onScroll = () => {
    header.classList.toggle('is-scrolled', window.scrollY > 20);
  };

  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  /* ---------- Mobile drawer ---------- */
  const isOpen = () => header.classList.contains('menu-is-open');

  const openMenu = () => {
    header.classList.add('menu-is-open');
    document.body.classList.add('menu-open');
    toggle.setAttribute('aria-expanded', 'true');
    toggle.setAttribute('aria-label', 'Close menu');

    // Move focus into the menu once it has slid in
    setTimeout(() => {
      if (links[0]) links[0].focus();
    }, 350);
  };

  const closeMenu = (returnFocus = true) => {
    if (!isOpen()) return;

    header.classList.remove('menu-is-open');
    document.body.classList.remove('menu-open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Open menu');

    if (returnFocus) toggle.focus();
  };

  toggle.addEventListener('click', () => {
    isOpen() ? closeMenu() : openMenu();
  });

  overlay.addEventListener('click', () => closeMenu());

  // Close when any link inside the drawer is clicked
  nav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      if (mobileQuery.matches) closeMenu(false);
    });
  });

  // Keyboard: Escape closes, Tab stays inside the open drawer
  document.addEventListener('keydown', (e) => {
    if (!isOpen()) return;

    if (e.key === 'Escape') {
      closeMenu();
      return;
    }

    if (e.key === 'Tab') {
      const focusable = [toggle, ...nav.querySelectorAll('a, button')];
      const first = focusable[0];
      const last = focusable[focusable.length - 1];

      if (e.shiftKey && document.activeElement === first) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  });

  // Reset the drawer when resizing up to desktop
  mobileQuery.addEventListener('change', (e) => {
    if (!e.matches) closeMenu(false);
  });

  /* ---------- Active link on scroll (scroll spy) ---------- */
  // Works with "#services" and with full links like "https://site.com/#services" (WordPress menus)
  const cleanPath = (path) => path.replace(/\/(index\.html?)?$/, '');
  const sectionId = (link) => {
    try {
      const url = new URL(link.getAttribute('href') || '', window.location.href);
      const samePage = url.origin === window.location.origin && cleanPath(url.pathname) === cleanPath(window.location.pathname);
      return samePage && url.hash.length > 1 ? decodeURIComponent(url.hash.slice(1)) : '';
    } catch (err) {
      return '';
    }
  };

  const setActive = (id) => {
    links.forEach((link) => {
      const match = sectionId(link) === id;
      link.classList.toggle('is-active', match);
      if (match) {
        link.setAttribute('aria-current', 'page');
      } else {
        link.removeAttribute('aria-current');
      }
    });
  };

  const sections = Array.from(links)
    .map((link) => {
      const id = sectionId(link);
      return id ? document.getElementById(id) : null;
    })
    .filter(Boolean);

  if ('IntersectionObserver' in window && sections.length) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) setActive(entry.target.id);
        });
      },
      { rootMargin: '-45% 0px -50% 0px' }
    );

    sections.forEach((section) => observer.observe(section));
  }
}


/* ==========================================================================
   01b. Header search dialog
   --------------------------------------------------------------------------
   Opens from the search icon, "/" or Ctrl/Cmd + K. Escape, the backdrop
   or the close button closes it. The scope pills switch where the form
   searches (data-action on each radio).
   ========================================================================== */
function initHeaderSearch() {
  const header = document.querySelector('.header');
  if (!header) return;

  const dialog = header.querySelector('.header__search');
  const openBtn = header.querySelector('.header__search-btn');
  if (!dialog || !openBtn || header.dataset.searchReady) return;
  header.dataset.searchReady = '1';

  const panel = dialog.querySelector('.header__search-panel');
  const form = dialog.querySelector('.header__search-form');
  const input = dialog.querySelector('.header__search-input');
  const toggle = header.querySelector('.header__toggle');
  let lastFocus = null;

  const isOpen = () => header.classList.contains('search-is-open');

  const open = () => {
    if (isOpen()) return;
    // Close the mobile menu first
    if (header.classList.contains('menu-is-open') && toggle) toggle.click();

    lastFocus = document.activeElement;
    header.classList.add('search-is-open');
    document.body.classList.add('search-open');
    openBtn.setAttribute('aria-expanded', 'true');
    setTimeout(() => input && input.focus(), 60);
  };

  const close = () => {
    if (!isOpen()) return;
    header.classList.remove('search-is-open');
    document.body.classList.remove('search-open');
    openBtn.setAttribute('aria-expanded', 'false');
    if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
  };

  openBtn.addEventListener('click', open);
  dialog.querySelectorAll('[data-search-close]').forEach((el) => el.addEventListener('click', close));

  // Scope pills change where the form goes
  dialog.querySelectorAll('.header__search-scope input[data-action]').forEach((radio) => {
    radio.addEventListener('change', () => {
      if (radio.checked) form.setAttribute('action', radio.dataset.action);
      if (input) input.focus();
    });
  });

  // The scope radios are only for choosing the page, don't send them
  form.addEventListener('submit', (e) => {
    if (!input.value.trim()) {
      e.preventDefault();
      input.focus();
      return;
    }
    dialog.querySelectorAll('.header__search-scope input[data-action]').forEach((radio) => {
      radio.disabled = true;
    });
    setTimeout(() => {
      dialog.querySelectorAll('.header__search-scope input[data-action]').forEach((radio) => {
        radio.disabled = false;
      });
    }, 0);
  });

  document.addEventListener('keydown', (e) => {
    const typing = e.target.closest && e.target.closest('input, textarea, select, [contenteditable="true"]');

    if (!isOpen()) {
      const shortcut = (e.key === '/' && !typing) || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k');
      if (shortcut) {
        e.preventDefault();
        open();
      }
      return;
    }

    if (e.key === 'Escape') {
      e.preventDefault();
      close();
      return;
    }

    // Keep Tab inside the dialog
    if (e.key === 'Tab') {
      const focusable = Array.from(panel.querySelectorAll('a[href], button, input:not([disabled])'))
        .filter((el) => el.offsetParent !== null && !(el.type === 'radio' && !el.checked));
      if (!focusable.length) return;
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      if (e.shiftKey && document.activeElement === first) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  });
}


/* ==========================================================================
   02. Hero — typing words effect
   ========================================================================== */
function initHeroTyping() {
  const el = document.querySelector('.hero .hero__typed');
  if (!el) return;

  let words = [];
  try {
    words = JSON.parse(el.dataset.words || '[]');
  } catch (err) {
    return;
  }
  if (words.length < 2) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const TYPE_SPEED = 85;
  const DELETE_SPEED = 45;
  const HOLD_TIME = 2000;

  let wordIndex = 0;
  let charIndex = words[0].length;
  let deleting = true;

  const tick = () => {
    // Reduced motion: simply swap the words, no typing
    if (reduceMotion) {
      wordIndex = (wordIndex + 1) % words.length;
      el.textContent = words[wordIndex];
      setTimeout(tick, 2600);
      return;
    }

    const word = words[wordIndex];

    if (deleting) {
      charIndex--;
      el.textContent = word.slice(0, charIndex);

      if (charIndex === 0) {
        deleting = false;
        wordIndex = (wordIndex + 1) % words.length;
        setTimeout(tick, 350);
        return;
      }
      setTimeout(tick, DELETE_SPEED);
    } else {
      const next = words[wordIndex];
      charIndex++;
      el.textContent = next.slice(0, charIndex);

      if (charIndex === next.length) {
        deleting = true;
        setTimeout(tick, HOLD_TIME);
        return;
      }
      setTimeout(tick, TYPE_SPEED);
    }
  };

  setTimeout(tick, HOLD_TIME + 400);
}


/* ==========================================================================
   03. Tech stack — seamless marquee
   --------------------------------------------------------------------------
   Duplicates each track's items once so the CSS animation (-50%) loops
   without a gap. Clones are hidden from screen readers.
   ========================================================================== */
function initStackMarquee() {
  const tracks = document.querySelectorAll('.stack .stack__track');

  tracks.forEach((track) => {
    if (track.dataset.cloned) return;

    Array.from(track.children).forEach((item) => {
      const clone = item.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      track.appendChild(clone);
    });

    track.dataset.cloned = 'true';
  });
}


/* ==========================================================================
   04. Reveal on scroll (shared)
   --------------------------------------------------------------------------
   Any element with [data-reveal] fades up when it enters the viewport.
   Optional stagger: style="--delay: 0.1s"
   ========================================================================== */
function initReveal() {
  const items = document.querySelectorAll('[data-reveal]');
  if (!items.length) return;

  if (!('IntersectionObserver' in window)) {
    items.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        const el = entry.target;
        el.classList.add('is-visible');
        obs.unobserve(el);

        // Remove the stagger delay after the reveal so hover effects feel instant
        const delay = parseFloat(getComputedStyle(el).getPropertyValue('--delay')) || 0;
        setTimeout(() => el.style.setProperty('--delay', '0s'), 900 + delay * 1000);
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
  );

  items.forEach((el) => observer.observe(el));
}


/* ==========================================================================
   05. Number counters (shared)
   --------------------------------------------------------------------------
   <span data-count="120">120</span> counts up from 0 when it scrolls into
   view. The final number is in the HTML, so it still shows without JS.
   ========================================================================== */
function initCounters() {
  const counters = document.querySelectorAll('[data-count]');
  if (!counters.length) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion || !('IntersectionObserver' in window)) return;

  const DURATION = 1800;
  const easeOut = (t) => 1 - Math.pow(1 - t, 3);

  const animate = (el) => {
    const target = parseFloat(el.dataset.count) || 0;
    const start = performance.now();

    const step = (now) => {
      const progress = Math.min((now - start) / DURATION, 1);
      el.textContent = Math.round(target * easeOut(progress)).toLocaleString();
      if (progress < 1) requestAnimationFrame(step);
    };

    requestAnimationFrame(step);
  };

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        animate(entry.target);
        obs.unobserve(entry.target);
      });
    },
    { threshold: 0.6 }
  );

  counters.forEach((el) => {
    el.textContent = '0';
    observer.observe(el);
  });
}


/* ==========================================================================
   06. Filter tabs (shared: portfolio + code library)
   --------------------------------------------------------------------------
   Buttons use data-filter="wordpress"; items use data-category="wordpress
   ecommerce" (space separated, an item can be in several categories).
   ========================================================================== */
function initFilters() {
  setupFilter('.work', '.work__filter', '.work__col', '.work__count');
  setupFilter('.lib', '.lib__filter', '.lib__col', '.lib__count');
}

function setupFilter(rootSel, buttonSel, itemSel, countSel) {
  const root = document.querySelector(rootSel);
  if (!root) return;

  const buttons = root.querySelectorAll(buttonSel);
  const items = root.querySelectorAll(itemSel);
  if (!buttons.length || !items.length) return;

  const categoriesOf = (item) => (item.dataset.category || '').split(/\s+/).filter(Boolean);

  // Fill the counters on each button
  buttons.forEach((btn) => {
    const filter = btn.dataset.filter;
    const count = filter === 'all'
      ? items.length
      : Array.from(items).filter((item) => categoriesOf(item).includes(filter)).length;

    const counter = btn.querySelector(countSel);
    if (counter) counter.textContent = count;
  });

  const applyFilter = (filter) => {
    items.forEach((item) => {
      const match = filter === 'all' || categoriesOf(item).includes(filter);

      if (match) {
        const wasHidden = item.hidden;
        item.hidden = false;

        // Make sure reveal-on-scroll content is visible after filtering
        const card = item.querySelector('[data-reveal]');
        if (card) card.classList.add('is-visible');

        if (wasHidden) {
          item.classList.remove('is-entering');
          void item.offsetWidth; // restart the animation
          item.classList.add('is-entering');
        }
      } else {
        item.hidden = true;
        item.classList.remove('is-entering');
      }
    });
  };

  buttons.forEach((btn) => {
    btn.addEventListener('click', () => {
      buttons.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
      });

      applyFilter(btn.dataset.filter);
    });
  });
}


/* ==========================================================================
   07. Code library — copy buttons
   ========================================================================== */
function initCopyButtons() {
  const buttons = document.querySelectorAll('.lib .lib__copy, .clib .clib__copy');
  if (!buttons.length) return;

  const status = document.getElementById('lib-status') || document.querySelector('[data-copy-status]');

  const fallbackCopy = (text) => {
    const area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.appendChild(area);
    area.select();

    let ok = false;
    try {
      ok = document.execCommand('copy');
    } catch (err) {
      ok = false;
    }

    document.body.removeChild(area);
    return ok;
  };

  const copyText = async (text) => {
    if (navigator.clipboard && window.isSecureContext) {
      try {
        await navigator.clipboard.writeText(text);
        return true;
      } catch (err) {
        return fallbackCopy(text);
      }
    }
    return fallbackCopy(text);
  };

  buttons.forEach((btn) => {
    const label = btn.querySelector('.lib__copy-text, .clib__copy-text');
    let timer;

    btn.addEventListener('click', async () => {
      const card = btn.closest('.lib__card, .clib__card');
      const code = card ? card.querySelector('pre code') : null;
      if (!code) return;

      const ok = await copyText(code.textContent);

      clearTimeout(timer);
      btn.classList.toggle('is-copied', ok);
      label.textContent = ok ? 'Copied!' : 'Press Ctrl+C';
      if (status) status.textContent = ok ? 'Code copied to clipboard' : 'Copy failed, please copy manually';

      if (ok) {
        // Library page: bump the visible copy counter
        const counter = card.querySelector('.clib__copies');
        if (counter) {
          const n = (parseInt(card.dataset.copies, 10) || 0) + 1;
          card.dataset.copies = n;
          counter.textContent = n.toLocaleString('en-US');
        }
      } else {
        // Select the code so the user can copy it by hand
        const range = document.createRange();
        range.selectNodeContents(code);
        const sel = window.getSelection();
        sel.removeAllRanges();
        sel.addRange(range);
      }

      timer = setTimeout(() => {
        btn.classList.remove('is-copied');
        label.textContent = 'Copy';
        if (status) status.textContent = '';
      }, 2000);
    });
  });
}


/* ==========================================================================
   08. Testimonials slider
   --------------------------------------------------------------------------
   Uses native horizontal scrolling with scroll-snap (works with touch,
   trackpad and keyboard). The arrows move one card at a time and the
   counter + progress bar follow the scroll position.
   ========================================================================== */
function initTestimonials() {
  const section = document.querySelector('.testi');
  if (!section) return;

  const track = section.querySelector('.testi__track');
  const slides = section.querySelectorAll('.testi__slide');
  const prev = section.querySelector('.testi__arrow--prev');
  const next = section.querySelector('.testi__arrow--next');
  const current = section.querySelector('.testi__current');
  const total = section.querySelector('.testi__total');
  const fill = section.querySelector('.testi__bar-fill');
  if (!track || !slides.length) return;

  const pad = (n) => String(n).padStart(2, '0');
  if (total) total.textContent = pad(slides.length);

  // Distance between the start of one card and the next
  const step = () => {
    if (slides.length < 2) return track.clientWidth;
    return slides[1].offsetLeft - slides[0].offsetLeft;
  };

  const update = () => {
    const maxScroll = track.scrollWidth - track.clientWidth;
    const atStart = track.scrollLeft <= 2;
    const atEnd = track.scrollLeft >= maxScroll - 2;

    // Index of the first fully visible card (last card when scrolled to the end)
    let index = Math.round(track.scrollLeft / step());
    if (atEnd) index = slides.length - Math.max(1, Math.round(track.clientWidth / step()));
    index = Math.min(Math.max(index, 0), slides.length - 1);

    if (current) current.textContent = pad(index + 1);
    if (prev) prev.disabled = atStart;
    if (next) next.disabled = atEnd;

    if (fill) {
      const visible = track.clientWidth / track.scrollWidth;
      const progress = maxScroll > 0 ? track.scrollLeft / maxScroll : 1;
      fill.style.width = `${(visible + (1 - visible) * progress) * 100}%`;
    }
  };

  prev && prev.addEventListener('click', () => track.scrollBy({ left: -step() }));
  next && next.addEventListener('click', () => track.scrollBy({ left: step() }));

  let ticking = false;
  track.addEventListener('scroll', () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => {
      update();
      ticking = false;
    });
  }, { passive: true });

  window.addEventListener('resize', update);
  update();
}


/* ==========================================================================
   09. FAQ accordion
   --------------------------------------------------------------------------
   One answer open at a time. Click an open question again to close it.
   ========================================================================== */
function initFaq() {
  const items = document.querySelectorAll('.faq .faq__item');
  if (!items.length) return;

  const setOpen = (item, open) => {
    item.classList.toggle('is-open', open);
    const btn = item.querySelector('.faq__btn');
    if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  };

  items.forEach((item) => {
    const btn = item.querySelector('.faq__btn');
    if (!btn) return;

    btn.addEventListener('click', () => {
      const willOpen = !item.classList.contains('is-open');
      items.forEach((other) => setOpen(other, false));
      if (willOpen) setOpen(item, true);
    });
  });
}


/* ==========================================================================
   10. Contact form
   --------------------------------------------------------------------------
   Validates the fields in the browser. If the form's action is "#" (demo)
   it shows the success message without sending anything. With the
   data-ajax attribute (WordPress theme) it sends in the background and
   shows server errors; otherwise the browser submits normally.
   ========================================================================== */
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

function initContactForm() {
  const form = document.querySelector('.contact .contact__form');
  if (!form) return;

  const success = document.querySelector('.contact .contact__success');
  const resetBtn = document.querySelector('.contact .contact__reset');
  const submitBtn = form.querySelector('.contact__submit');

  const rules = {
    name: (v) => (v.trim().length >= 2 ? '' : 'Please enter your name.'),
    email: (v) => (EMAIL_RE.test(v.trim()) ? '' : 'Please enter a valid email address.'),
    message: (v) => (v.trim().length >= 10 ? '' : 'Please add a few words about your project (10+ characters).'),
  };

  const showError = (field, message) => {
    const error = document.getElementById(`${field.id}-error`);
    field.setAttribute('aria-invalid', message ? 'true' : 'false');
    if (error) error.textContent = message;
  };

  const validateField = (field) => {
    const rule = rules[field.name];
    if (!rule) return true;
    const message = rule(field.value);
    showError(field, message);
    return !message;
  };

  // Validate on blur, and re-check while typing once a field has an error
  Object.keys(rules).forEach((name) => {
    const field = form.elements[name];
    if (!field) return;
    field.addEventListener('blur', () => {
      if (field.value.trim()) validateField(field);
    });
    field.addEventListener('input', () => {
      if (field.getAttribute('aria-invalid') === 'true') validateField(field);
    });
  });

  form.addEventListener('submit', (e) => {
    let firstInvalid = null;

    Object.keys(rules).forEach((name) => {
      const field = form.elements[name];
      if (field && !validateField(field) && !firstInvalid) firstInvalid = field;
    });

    if (firstInvalid) {
      e.preventDefault();
      firstInvalid.focus();
      return;
    }

    const action = form.getAttribute('action') || '#';
    const formError = form.querySelector('.contact__form-error');
    const setFormError = (message) => {
      if (!formError) return;
      formError.textContent = message || '';
      formError.hidden = !message;
    };
    const showSuccess = () => {
      submitBtn.classList.remove('is-loading');
      submitBtn.disabled = false;
      setFormError('');
      form.hidden = true;
      if (success) {
        success.hidden = false;
        success.focus();
      }
    };

    // Demo mode (static HTML): fake a short send, then show the success message
    if (action === '#') {
      e.preventDefault();
      submitBtn.classList.add('is-loading');
      setTimeout(showSuccess, 700);
      return;
    }

    // No data-ajax attribute or no fetch support: let the browser submit normally
    if (!form.hasAttribute('data-ajax') || !window.fetch || !window.FormData) return;

    // WordPress: send in the background, then show success or the errors
    e.preventDefault();
    setFormError('');
    submitBtn.classList.add('is-loading');
    submitBtn.disabled = true;

    const data = new FormData(form);
    data.append('themidev_ajax', '1');

    fetch(action, { method: 'POST', body: data, credentials: 'same-origin' })
      .then((res) => res.json().catch(() => ({ success: false, data: {} })))
      .then((json) => {
        if (json && json.success) {
          showSuccess();
          return;
        }
        submitBtn.classList.remove('is-loading');
        submitBtn.disabled = false;
        const info = (json && json.data) || {};
        const errors = info.errors || {};
        let firstField = null;
        Object.keys(errors).forEach((name) => {
          const field = form.elements[name];
          if (field) {
            showError(field, errors[name]);
            if (!firstField) firstField = field;
          }
        });
        setFormError(info.message || 'Sorry, your message could not be sent. Please try again or email me directly.');
        if (firstField) firstField.focus();
      })
      .catch(() => {
        submitBtn.classList.remove('is-loading');
        submitBtn.disabled = false;
        setFormError('Network error. Please check your connection and try again.');
      });
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      form.reset();
      const formError = form.querySelector('.contact__form-error');
      if (formError) formError.hidden = true;
      form.querySelectorAll('[aria-invalid]').forEach((f) => f.setAttribute('aria-invalid', 'false'));
      success.hidden = true;
      form.hidden = false;
      const first = form.querySelector('input');
      if (first) first.focus();
    });
  }
}


/* ==========================================================================
   11. Footer — newsletter + current year
   ========================================================================== */
function initFooter() {
  const year = document.querySelector('.footer .footer__year');
  if (year) year.textContent = new Date().getFullYear();

  const form = document.querySelector('.footer .footer__news-form');
  if (!form) return;

  const input = form.querySelector('.footer__news-input');
  const msg = form.querySelector('.footer__news-msg');

  const setMsg = (text, type) => {
    msg.textContent = text;
    msg.classList.toggle('is-error', type === 'error');
    msg.classList.toggle('is-success', type === 'success');
  };

  input.addEventListener('input', () => {
    if (input.getAttribute('aria-invalid') === 'true' && EMAIL_RE.test(input.value.trim())) {
      input.setAttribute('aria-invalid', 'false');
      setMsg('', '');
    }
  });

  form.addEventListener('submit', (e) => {
    if (!EMAIL_RE.test(input.value.trim())) {
      e.preventDefault();
      input.setAttribute('aria-invalid', 'true');
      setMsg('Please enter a valid email address.', 'error');
      input.focus();
      return;
    }

    input.setAttribute('aria-invalid', 'false');

    const action = form.getAttribute('action') || '#';
    if (action !== '#') return; // real provider: submit normally

    e.preventDefault();
    setMsg("You're subscribed! Watch your inbox for the next tutorial.", 'success');
    form.reset();
  });
}


/* ==========================================================================
   12. Code Library page (code-library.html)
   --------------------------------------------------------------------------
   Cards are plain HTML (good for SEO / WordPress loops). This script only
   shows, hides and re-orders them.

   Card data attributes:
     data-lang="css"  data-category="layout"  data-level="beginner"
     data-date="2026-11-20"  data-copies="1840"  data-title="..."  data-search="keywords"

   Shareable URLs: code-library.html?q=grid&lang=css&cat=layout,forms&level=beginner&sort=popular
   ========================================================================== */
function initCodeLibraryPage() {
  const section = document.querySelector('.clib');
  if (!section) return;

  const PAGE_SIZE = 8;

  const grid = section.querySelector('.clib__grid');
  const cards = Array.from(section.querySelectorAll('.clib__card'));
  const search = document.getElementById('clib-search');
  const clearBtn = document.querySelector('.clib-hero .clib-hero__clear');
  const kbd = document.querySelector('.clib-hero .clib-hero__kbd');
  const popular = document.querySelectorAll('.clib-hero .clib-hero__tag');
  const sortSelect = section.querySelector('.clib__sort-select');
  const viewBtns = section.querySelectorAll('.clib__view-btn');
  const shownEl = section.querySelector('.clib__shown');
  const totalEl = section.querySelector('.clib__total');
  const activeList = section.querySelector('.clib__active');
  const empty = section.querySelector('.clib__empty');
  const more = section.querySelector('.clib__more');
  const moreBtn = section.querySelector('.clib__more-btn');
  const moreCount = section.querySelector('.clib__more-count');
  const filterBtn = section.querySelector('.clib__filter-btn');
  const filterBadge = section.querySelector('.clib__filter-badge');
  const sidebar = section.querySelector('.clib__sidebar');
  const overlay = section.querySelector('.clib__overlay');
  const closeBtn = section.querySelector('.clib__sidebar-close');
  const applyBtn = section.querySelector('.clib__apply');
  const applyCount = section.querySelector('.clib__apply-count');
  const mobileQuery = window.matchMedia('(max-width: 991px)');

  const state = { q: '', lang: 'all', cats: [], levels: [], sort: 'newest', limit: PAGE_SIZE };

  const labelOf = (input) => {
    const label = input.closest('label');
    const text = label && label.querySelector('.clib__opt-label, span:last-child');
    return text ? text.textContent.trim() : input.value;
  };

  /* ---------- Counts in the sidebar + hero stats ---------- */
  const fillCounts = () => {
    section.querySelectorAll('[data-count-for]').forEach((el) => {
      const [type, value] = el.dataset.countFor.split(':');
      let n;
      if (type === 'lang') n = value === 'all' ? cards.length : cards.filter((c) => c.dataset.lang === value).length;
      else n = cards.filter((c) => c.dataset.category === value).length;
      el.textContent = n;
    });

    const stat = (key, n) => {
      const el = document.querySelector(`.clib-hero [data-stat="${key}"]`);
      if (el) el.textContent = n;
    };
    stat('snippets', cards.length);
    stat('languages', new Set(cards.map((c) => c.dataset.lang)).size);
    stat('categories', new Set(cards.map((c) => c.dataset.category)).size);
  };

  /* ---------- Matching ---------- */
  const matches = (card) => {
    const d = card.dataset;
    if (state.lang !== 'all' && d.lang !== state.lang) return false;
    if (state.cats.length && !state.cats.includes(d.category)) return false;
    if (state.levels.length && !state.levels.includes(d.level)) return false;

    if (state.q) {
      const haystack = `${d.search} ${card.querySelector('pre').textContent}`.toLowerCase();
      const words = state.q.toLowerCase().split(/\s+/).filter(Boolean);
      if (!words.every((w) => haystack.includes(w))) return false;
    }
    return true;
  };

  const sorters = {
    newest: (a, b) => b.dataset.date.localeCompare(a.dataset.date),
    popular: (a, b) => (parseInt(b.dataset.copies, 10) || 0) - (parseInt(a.dataset.copies, 10) || 0),
    az: (a, b) => a.dataset.title.localeCompare(b.dataset.title),
  };

  /* ---------- Render ---------- */
  const render = () => {
    const matched = cards.filter(matches).sort(sorters[state.sort] || sorters.newest);

    // Re-order the DOM so the visual and keyboard order match the sort
    matched.forEach((card) => grid.appendChild(card));

    cards.forEach((card) => { card.hidden = true; });
    matched.slice(0, state.limit).forEach((card) => { card.hidden = false; });

    const shown = Math.min(state.limit, matched.length);
    shownEl.textContent = shown;
    totalEl.textContent = matched.length;
    if (applyCount) applyCount.textContent = matched.length;

    empty.hidden = matched.length > 0;
    grid.hidden = matched.length === 0;

    const remaining = matched.length - shown;
    more.hidden = remaining <= 0;
    if (moreCount) moreCount.textContent = remaining > 0 ? `+${remaining}` : '';

    renderActive();
    syncUrl();
    measureCode();
  };

  /* ---------- Active filter chips ---------- */
  const X = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

  const renderActive = () => {
    const chips = [];

    if (state.q) chips.push({ key: 'q', label: `"${state.q}"` });
    if (state.lang !== 'all') {
      const input = section.querySelector(`input[name="lang"][value="${state.lang}"]`);
      chips.push({ key: 'lang', label: input ? labelOf(input) : state.lang });
    }
    state.cats.forEach((v) => {
      const input = section.querySelector(`input[name="category"][value="${v}"]`);
      chips.push({ key: 'category', value: v, label: input ? labelOf(input) : v });
    });
    state.levels.forEach((v) => {
      const input = section.querySelector(`input[name="level"][value="${v}"]`);
      chips.push({ key: 'level', value: v, label: input ? labelOf(input) : v });
    });

    const filterCount = chips.filter((c) => c.key !== 'q').length;
    filterBadge.textContent = filterCount;
    filterBadge.hidden = filterCount === 0;

    activeList.innerHTML = '';
    activeList.hidden = chips.length === 0;
    if (!chips.length) return;

    chips.forEach((chip) => {
      const li = document.createElement('li');
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'clib__active-chip';
      btn.setAttribute('aria-label', `Remove filter: ${chip.label}`);
      btn.innerHTML = `<span></span>${X}`;
      btn.querySelector('span').textContent = chip.label;
      btn.addEventListener('click', () => removeFilter(chip));
      li.appendChild(btn);
      activeList.appendChild(li);
    });

    const li = document.createElement('li');
    const clear = document.createElement('button');
    clear.type = 'button';
    clear.className = 'clib__active-clear';
    clear.textContent = 'Clear all';
    clear.addEventListener('click', resetAll);
    li.appendChild(clear);
    activeList.appendChild(li);
  };

  const removeFilter = (chip) => {
    if (chip.key === 'q') setSearch('');
    if (chip.key === 'lang') {
      state.lang = 'all';
      section.querySelector('input[name="lang"][value="all"]').checked = true;
    }
    if (chip.key === 'category') {
      state.cats = state.cats.filter((v) => v !== chip.value);
      section.querySelector(`input[name="category"][value="${chip.value}"]`).checked = false;
    }
    if (chip.key === 'level') {
      state.levels = state.levels.filter((v) => v !== chip.value);
      section.querySelector(`input[name="level"][value="${chip.value}"]`).checked = false;
    }
    state.limit = PAGE_SIZE;
    render();
  };

  /* ---------- Long code: "Show full code" ---------- */
  const measureCode = () => {
    section.querySelectorAll('.clib__card:not([hidden]) .clib__code').forEach((box) => {
      const pre = box.querySelector('pre');
      const btn = box.querySelector('.clib__expand');
      if (box.classList.contains('is-expanded')) return;
      const isLong = pre.scrollHeight > pre.clientHeight + 4;
      box.classList.toggle('is-long', isLong);
      btn.hidden = !isLong;
    });
  };

  section.querySelectorAll('.clib__expand').forEach((btn) => {
    btn.addEventListener('click', () => {
      const box = btn.closest('.clib__code');
      const open = box.classList.toggle('is-expanded');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.textContent = open ? 'Show less' : 'Show full code';
    });
  });

  /* ---------- URL sync (shareable filters) ---------- */
  const syncUrl = () => {
    const params = new URLSearchParams();
    if (state.q) params.set('q', state.q);
    if (state.lang !== 'all') params.set('lang', state.lang);
    if (state.cats.length) params.set('cat', state.cats.join(','));
    if (state.levels.length) params.set('level', state.levels.join(','));
    if (state.sort !== 'newest') params.set('sort', state.sort);

    const query = params.toString();
    const url = `${window.location.pathname}${query ? `?${query}` : ''}${window.location.hash}`;
    try {
      window.history.replaceState(null, '', url);
    } catch (err) {
      /* file:// or sandboxed pages may block this; filters still work */
    }
  };

  const readUrl = () => {
    const params = new URLSearchParams(window.location.search);
    const list = (key) => (params.get(key) || '').split(',').map((s) => s.trim()).filter(Boolean);

    const lang = params.get('lang');
    if (lang && section.querySelector(`input[name="lang"][value="${CSS.escape(lang)}"]`)) {
      state.lang = lang;
      section.querySelector(`input[name="lang"][value="${CSS.escape(lang)}"]`).checked = true;
    }

    state.cats = list('cat').filter((v) => section.querySelector(`input[name="category"][value="${CSS.escape(v)}"]`));
    state.cats.forEach((v) => { section.querySelector(`input[name="category"][value="${CSS.escape(v)}"]`).checked = true; });

    state.levels = list('level').filter((v) => section.querySelector(`input[name="level"][value="${CSS.escape(v)}"]`));
    state.levels.forEach((v) => { section.querySelector(`input[name="level"][value="${CSS.escape(v)}"]`).checked = true; });

    const sort = params.get('sort');
    if (sort && sorters[sort]) {
      state.sort = sort;
      sortSelect.value = sort;
    }

    const q = params.get('q');
    if (q) setSearch(q, false);
  };

  /* ---------- Search ---------- */
  const setSearch = (value, doRender = true) => {
    search.value = value;
    state.q = value.trim();
    clearBtn.hidden = !value;
    if (kbd) kbd.hidden = !!value;
    popular.forEach((tag) => tag.classList.toggle('is-active', tag.dataset.search === state.q));
    if (doRender) {
      state.limit = PAGE_SIZE;
      render();
    }
  };

  let searchTimer;
  search.addEventListener('input', () => {
    clearBtn.hidden = !search.value;
    if (kbd) kbd.hidden = !!search.value;
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => setSearch(search.value), 180);
  });

  search.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && search.value) {
      e.preventDefault();
      setSearch('');
    }
    if (e.key === 'Enter') {
      e.preventDefault();
      document.getElementById('snippets').scrollIntoView({ behavior: 'smooth' });
    }
  });

  clearBtn.addEventListener('click', () => {
    setSearch('');
    search.focus();
  });

  popular.forEach((tag) => {
    tag.addEventListener('click', () => {
      setSearch(tag.dataset.search);
      document.getElementById('snippets').scrollIntoView({ behavior: 'smooth' });
    });
  });

  // Press "/" anywhere to jump to the search box
  document.addEventListener('keydown', (e) => {
    if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
    const tag = (document.activeElement && document.activeElement.tagName) || '';
    if (['INPUT', 'TEXTAREA', 'SELECT'].includes(tag) || document.activeElement.isContentEditable) return;
    e.preventDefault();
    search.focus();
  });

  /* ---------- Sidebar inputs ---------- */
  section.querySelectorAll('input[name="lang"]').forEach((input) => {
    input.addEventListener('change', () => {
      state.lang = input.value;
      state.limit = PAGE_SIZE;
      render();
    });
  });

  section.querySelectorAll('input[name="category"]').forEach((input) => {
    input.addEventListener('change', () => {
      state.cats = Array.from(section.querySelectorAll('input[name="category"]:checked')).map((i) => i.value);
      state.limit = PAGE_SIZE;
      render();
    });
  });

  section.querySelectorAll('input[name="level"]').forEach((input) => {
    input.addEventListener('change', () => {
      state.levels = Array.from(section.querySelectorAll('input[name="level"]:checked')).map((i) => i.value);
      state.limit = PAGE_SIZE;
      render();
    });
  });

  const resetAll = () => {
    state.lang = 'all';
    state.cats = [];
    state.levels = [];
    state.limit = PAGE_SIZE;
    section.querySelector('input[name="lang"][value="all"]').checked = true;
    section.querySelectorAll('input[name="category"], input[name="level"]').forEach((i) => { i.checked = false; });
    setSearch('', false);
    render();
  };

  section.querySelector('.clib__reset').addEventListener('click', resetAll);
  section.querySelector('.clib__empty-reset').addEventListener('click', resetAll);

  /* ---------- Sort + view ---------- */
  sortSelect.addEventListener('change', () => {
    state.sort = sortSelect.value;
    render();
  });

  const setView = (view) => {
    grid.dataset.view = view;
    viewBtns.forEach((b) => {
      const active = b.dataset.view === view;
      b.classList.toggle('is-active', active);
      b.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
    try { localStorage.setItem('themidev-lib-view', view); } catch (err) { /* storage unavailable */ }
    measureCode();
  };

  viewBtns.forEach((btn) => btn.addEventListener('click', () => setView(btn.dataset.view)));

  try {
    const saved = localStorage.getItem('themidev-lib-view');
    if (saved === 'list' || saved === 'grid') setView(saved);
  } catch (err) { /* storage unavailable */ }

  /* ---------- Load more ---------- */
  moreBtn.addEventListener('click', () => {
    const firstNew = cards.filter((c) => !c.hidden).length;
    state.limit += PAGE_SIZE;
    render();
    // Move focus to the first newly shown card for keyboard users
    const visible = Array.from(grid.children).filter((c) => !c.hidden);
    const target = visible[firstNew] && visible[firstNew].querySelector('.clib__card-title a');
    if (target) target.focus({ preventScroll: true });
  });

  /* ---------- Filters drawer (tablets & phones) ---------- */
  const openDrawer = () => {
    section.classList.add('filters-open');
    document.body.classList.add('menu-open');
    filterBtn.setAttribute('aria-expanded', 'true');
    setTimeout(() => closeBtn.focus(), 300);
  };

  const closeDrawer = (returnFocus = true) => {
    if (!section.classList.contains('filters-open')) return;
    section.classList.remove('filters-open');
    document.body.classList.remove('menu-open');
    filterBtn.setAttribute('aria-expanded', 'false');
    if (returnFocus) filterBtn.focus();
  };

  filterBtn.addEventListener('click', openDrawer);
  closeBtn.addEventListener('click', () => closeDrawer());
  overlay.addEventListener('click', () => closeDrawer());
  applyBtn.addEventListener('click', () => {
    closeDrawer(false);
    document.getElementById('snippets').scrollIntoView({ behavior: 'smooth' });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDrawer();
  });

  mobileQuery.addEventListener('change', (e) => {
    if (!e.matches) closeDrawer(false);
  });

  window.addEventListener('resize', () => {
    clearTimeout(initCodeLibraryPage.resizeTimer);
    initCodeLibraryPage.resizeTimer = setTimeout(measureCode, 150);
  });

  /* ---------- Go ---------- */
  fillCounts();
  readUrl();
  render();

  // If the page was opened with #snippet-id, make sure that card is visible
  if (window.location.hash.startsWith('#snippet-')) {
    const target = document.querySelector(window.location.hash);
    if (target && target.hidden) {
      resetAll();
      state.limit = cards.length;
      render();
      target.scrollIntoView();
    }
  }
}


/* ==========================================================================
   13. Single snippet page (snippet.html)
   ========================================================================== */

// Shared copy helper (Clipboard API with a textarea fallback)
async function copyToClipboard(text) {
  if (navigator.clipboard && window.isSecureContext) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch (err) {
      /* fall through to the fallback */
    }
  }

  const area = document.createElement('textarea');
  area.value = text;
  area.setAttribute('readonly', '');
  area.style.position = 'fixed';
  area.style.opacity = '0';
  document.body.appendChild(area);
  area.select();
  let ok = false;
  try {
    ok = document.execCommand('copy');
  } catch (err) {
    ok = false;
  }
  document.body.removeChild(area);
  return ok;
}

// Briefly swap a button label to show the copy result
function flashButton(btn, label, ok, okText = 'Copied!', resetText) {
  const original = resetText || label.textContent;
  btn.classList.toggle('is-copied', ok);
  label.textContent = ok ? okText : 'Press Ctrl+C';
  clearTimeout(btn._flashTimer);
  btn._flashTimer = setTimeout(() => {
    btn.classList.remove('is-copied');
    label.textContent = original;
  }, 2000);
}

function initSnippetPage() {
  const page = document.querySelector('.snip');
  if (!page) return;

  const codeBox = page.querySelector('.snip-code');
  const tabs = Array.from(codeBox.querySelectorAll('.snip-code__tab'));
  const panels = Array.from(codeBox.querySelectorAll('.snip-code__panel'));
  const copyBtn = codeBox.querySelector('.snip-code__copy');
  const copyLabel = codeBox.querySelector('.snip-code__copy-text');
  const wrapBtn = codeBox.querySelector('.snip-code__wrap');
  const downloadBtn = codeBox.querySelector('.snip-code__download');
  const copiesEls = document.querySelectorAll('.snip-copies');

  const activeTab = () => tabs.find((t) => t.classList.contains('is-active'));
  const activeCode = () => {
    const panel = document.getElementById(activeTab().getAttribute('aria-controls'));
    return panel ? panel.querySelector('code') : null;
  };

  // Text of a code block, one line per .snip-code__line
  const codeText = (code) => Array.from(code.querySelectorAll('.snip-code__line'))
    .map((line) => line.textContent.replace(/\s+$/, ''))
    .join('\n');

  const bumpCopies = () => {
    copiesEls.forEach((el) => {
      const n = (parseInt(el.textContent.replace(/[^0-9]/g, ''), 10) || 0) + 1;
      el.textContent = n.toLocaleString('en-US');
    });
  };

  /* ---------- Tabs (with arrow-key support) ---------- */
  const selectTab = (tab, focus = false) => {
    tabs.forEach((t) => {
      const active = t === tab;
      t.classList.toggle('is-active', active);
      t.setAttribute('aria-selected', active ? 'true' : 'false');
      t.tabIndex = active ? 0 : -1;
    });
    panels.forEach((p) => { p.hidden = p.id !== tab.getAttribute('aria-controls'); });

    // Code tools don't apply to the Result tab
    const isResult = tab.id === 'tab-result';
    [copyBtn, wrapBtn, downloadBtn].forEach((b) => { b.disabled = isResult; });
    if (focus) tab.focus();
  };

  tabs.forEach((tab, i) => {
    tab.addEventListener('click', () => selectTab(tab));
    tab.addEventListener('keydown', (e) => {
      let next = null;
      if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
      if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
      if (e.key === 'Home') next = tabs[0];
      if (e.key === 'End') next = tabs[tabs.length - 1];
      if (next) {
        e.preventDefault();
        selectTab(next, true);
      }
    });
  });

  /* ---------- Copy / wrap / download ---------- */
  copyBtn.addEventListener('click', async () => {
    const code = activeCode();
    if (!code) return;
    const ok = await copyToClipboard(codeText(code));
    flashButton(copyBtn, copyLabel, ok, 'Copied!', 'Copy');
    if (ok) bumpCopies();
  });

  wrapBtn.addEventListener('click', () => {
    const on = codeBox.classList.toggle('is-wrapped');
    wrapBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
  });

  downloadBtn.addEventListener('click', () => {
    const code = activeCode();
    if (!code) return;
    const name = activeTab().dataset.file || 'snippet.txt';
    const type = name.endsWith('.css') ? 'text/css' : name.endsWith('.html') ? 'text/html' : 'text/plain';
    const blob = new Blob([codeText(code) + '\n'], { type });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = name;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
  });

  // Hero "Copy CSS" button
  const heroCopy = document.querySelector('.snip-hero .snip-hero__copy');
  if (heroCopy) {
    const label = heroCopy.querySelector('.snip-hero__copy-text');
    heroCopy.addEventListener('click', async () => {
      const code = document.querySelector(heroCopy.dataset.copyTarget);
      if (!code) return;
      const ok = await copyToClipboard(codeText(code));
      flashButton(heroCopy, label, ok, 'Copied!', 'Copy CSS');
      if (ok) bumpCopies();
    });
  }

  /* ---------- Live preview width ---------- */
  const range = codeBox.querySelector('.snip-code__range');
  const rangeOut = codeBox.querySelector('.snip-code__range-value');
  const frameWrap = codeBox.querySelector('.snip-code__frame-wrap');
  if (range && frameWrap) {
    const setWidth = () => {
      const max = parseInt(range.max, 10);
      const v = parseInt(range.value, 10);
      if (v >= max) {
        frameWrap.style.width = '100%';
        rangeOut.textContent = '100%';
      } else {
        frameWrap.style.width = `${v}px`;
        rangeOut.textContent = `${v}px`;
      }
    };
    range.addEventListener('input', setWidth);
    setWidth();
  }

  /* ---------- Share ---------- */
  const pageUrl = window.location.href.split('#')[0];
  const title = document.title;

  page.querySelectorAll('[data-share-net]').forEach((a) => {
    const u = encodeURIComponent(pageUrl);
    const t = encodeURIComponent(title);
    const links = {
      x: `https://twitter.com/intent/tweet?url=${u}&text=${t}`,
      linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${u}`,
      whatsapp: `https://wa.me/?text=${t}%20${u}`,
    };
    a.href = links[a.dataset.shareNet] || '#';
  });

  const copyLinkBtn = page.querySelector('[data-copy-link]');
  if (copyLinkBtn) {
    copyLinkBtn.addEventListener('click', async () => {
      const ok = await copyToClipboard(pageUrl);
      flashButton(copyLinkBtn, copyLinkBtn, ok, 'Link copied!', 'Copy link');
    });
  }

  // Hero "Share": native share sheet when available, otherwise copy the link
  const heroShare = document.querySelector('.snip-hero [data-share]');
  if (heroShare) {
    const label = heroShare.querySelector('span');
    heroShare.addEventListener('click', async () => {
      if (navigator.share) {
        try {
          await navigator.share({ title, url: pageUrl });
          return;
        } catch (err) {
          if (err && err.name === 'AbortError') return;
        }
      }
      const ok = await copyToClipboard(pageUrl);
      flashButton(heroShare, label, ok, 'Link copied!', 'Share');
    });
  }

  /* ---------- Helpful? vote ---------- */
  const voteBtns = page.querySelectorAll('.snip__vote-btn');
  const voteThanks = page.querySelector('.snip__vote-thanks');
  voteBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      voteBtns.forEach((b) => {
        b.classList.toggle('is-selected', b === btn);
        b.disabled = true;
      });
      voteThanks.textContent = btn.dataset.vote === 'yes'
        ? 'Thanks! Glad it helped.'
        : 'Thanks for the feedback. Let me know what was missing in the comments.';
      // Hook: send the vote to WordPress (admin-ajax.php / REST API) here
    });
  });

  /* ---------- Table of contents: highlight current section ---------- */
  const tocLinks = Array.from(page.querySelectorAll('.snip__toc-link'));
  const tocTargets = tocLinks
    .map((link) => document.querySelector(link.getAttribute('href')))
    .filter(Boolean);

  if (tocTargets.length) {
    // The current section is the last heading that has passed 35% of the viewport
    let spyTicking = false;
    const spy = () => {
      const line = window.innerHeight * 0.35;
      let current = tocTargets[0];
      tocTargets.forEach((t) => {
        if (t.getBoundingClientRect().top - line <= 0) current = t;
      });
      tocLinks.forEach((l) => l.classList.toggle('is-active', l.getAttribute('href') === `#${current.id}`));
      spyTicking = false;
    };
    window.addEventListener('scroll', () => {
      if (!spyTicking) {
        spyTicking = true;
        requestAnimationFrame(spy);
      }
    }, { passive: true });
    spy();
  }

  /* ---------- Reading progress bar ---------- */
  const bar = document.querySelector('.snip-progress__bar');
  if (bar) {
    let ticking = false;
    const update = () => {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      const p = max > 0 ? Math.min(window.scrollY / max, 1) : 0;
      bar.style.transform = `scaleX(${p})`;
      ticking = false;
    };
    window.addEventListener('scroll', () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
      }
    }, { passive: true });
    update();
  }

  initSnippetComments(page);
}


/* ---------- Comments (demo: adds the comment on the page only) ---------- */
function initSnippetComments(page) {
  const wrap = page.querySelector('.snip-comments');
  if (!wrap) return;

  const form = wrap.querySelector('.snip-comments__form');
  const list = wrap.querySelector('.snip-comments__list');
  const parentInput = form.querySelector('[name="comment_parent"]');
  const replying = wrap.querySelector('.snip-comments__replying');
  const replyingName = wrap.querySelector('.snip-comments__replying-name');
  const cancel = wrap.querySelector('.snip-comments__cancel');
  const status = wrap.querySelector('.snip-comments__status');
  const textarea = form.querySelector('#comment');
  const consent = form.querySelector('[name="wp-comment-cookies-consent"]');
  const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  const rules = {
    comment: (v) => (v.trim().length >= 3 ? '' : 'Please write a comment.'),
    author: (v) => (v.trim().length >= 2 ? '' : 'Please enter your name.'),
    email: (v) => (EMAIL.test(v.trim()) ? '' : 'Please enter a valid email address.'),
  };

  const check = (field) => {
    const msg = rules[field.name](field.value);
    field.setAttribute('aria-invalid', msg ? 'true' : 'false');
    const err = document.getElementById(`${field.id}-error`);
    if (err) err.textContent = msg;
    return !msg;
  };

  Object.keys(rules).forEach((name) => {
    const field = form.elements[name];
    field.addEventListener('input', () => {
      if (field.getAttribute('aria-invalid') === 'true') check(field);
    });
  });

  // Restore saved name/email (like WordPress's comment cookies)
  try {
    const saved = JSON.parse(localStorage.getItem('themidev-commenter') || 'null');
    if (saved) {
      form.elements.author.value = saved.author || '';
      form.elements.email.value = saved.email || '';
      consent.checked = true;
    }
  } catch (err) { /* storage unavailable */ }

  /* Reply / cancel */
  const setReply = (id, name) => {
    parentInput.value = id || '0';
    replying.hidden = !id;
    replyingName.textContent = name || '';
  };

  wrap.addEventListener('click', (e) => {
    const btn = e.target.closest('.snip-comments__reply');
    if (!btn) return;
    setReply(btn.dataset.replyId, btn.dataset.replyTo);
    form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => textarea.focus({ preventScroll: true }), 350);
  });

  cancel.addEventListener('click', () => {
    setReply(null);
    textarea.focus();
  });

  const initials = (name) => name.trim().split(/\s+/).slice(0, 2).map((p) => p[0]).join('').toUpperCase();

  const updateCount = () => {
    const n = wrap.querySelectorAll('.snip-comments__item').length;
    document.querySelectorAll('.snip-comment-count').forEach((el) => { el.textContent = n; });
  };

  form.addEventListener('submit', (e) => {
    let firstBad = null;
    ['comment', 'author', 'email'].forEach((name) => {
      const field = form.elements[name];
      if (!check(field) && !firstBad) firstBad = field;
    });

    if (firstBad) {
      e.preventDefault();
      firstBad.focus();
      return;
    }

    const action = form.getAttribute('action') || '#';
    if (action !== '#') return; // WordPress: let wp-comments-post.php handle it

    e.preventDefault();

    const author = form.elements.author.value.trim();
    const text = textarea.value.trim();

    try {
      if (consent.checked) {
        localStorage.setItem('themidev-commenter', JSON.stringify({ author, email: form.elements.email.value.trim() }));
      } else {
        localStorage.removeItem('themidev-commenter');
      }
    } catch (err) { /* storage unavailable */ }

    // Build the new comment safely (textContent, no HTML injection)
    const li = document.createElement('li');
    li.className = 'snip-comments__item is-new';
    li.id = `comment-new-${Date.now()}`;
    li.innerHTML = `
      <div class="snip-comments__body">
        <span class="snip-comments__avatar snip-comments__avatar--alt" aria-hidden="true"></span>
        <div class="snip-comments__content">
          <div class="snip-comments__head">
            <span class="snip-comments__name"></span>
            <time class="snip-comments__date"></time>
          </div>
          <p class="snip-comments__text"></p>
          <span class="snip-comments__pending">Awaiting moderation</span>
        </div>
      </div>`;
    li.querySelector('.snip-comments__avatar').textContent = initials(author);
    li.querySelector('.snip-comments__name').textContent = author;
    const now = new Date();
    const time = li.querySelector('.snip-comments__date');
    time.dateTime = now.toISOString().slice(0, 10);
    time.textContent = now.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    li.querySelector('.snip-comments__text').textContent = text;

    const parentId = parentInput.value;
    const parent = parentId !== '0' ? document.getElementById(`comment-${parentId}`) : null;
    if (parent) {
      // Replies go under the top-level comment (2 levels deep, like the design)
      const top = parent.closest('.snip-comments__list > .snip-comments__item') || parent;
      let children = top.querySelector(':scope > .snip-comments__children');
      if (!children) {
        children = document.createElement('ol');
        children.className = 'snip-comments__children';
        top.appendChild(children);
      }
      children.appendChild(li);
    } else {
      list.appendChild(li);
    }

    textarea.value = '';
    setReply(null);
    updateCount();
    status.textContent = 'Thanks! Your comment is awaiting moderation.';
    li.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => { status.textContent = ''; }, 5000);
  });
}


/* ==========================================================================
   14. Blog page (blog.html)
   --------------------------------------------------------------------------
   Posts are plain HTML cards (a WordPress loop can output the same markup).
   This script filters, searches and paginates them on the page.
   Shareable URLs: blog.html?cat=css&q=grid&page=2
   ========================================================================== */
function initBlogPage() {
  const section = document.querySelector('.posts');
  // Only the blog listing has the search box (related posts on post.html reuse .posts)
  if (!section || !document.getElementById('posts-search')) return;

  const PER_PAGE = 6;

  const grid = section.querySelector('.posts__grid');
  const cards = Array.from(section.querySelectorAll('.posts__card'));
  const tabs = section.querySelectorAll('.posts__tab');
  const sideCats = section.querySelectorAll('.posts__side-cat');
  const tagBtns = section.querySelectorAll('.posts__tag');
  const topicBtns = document.querySelectorAll('.posts-hero .posts-hero__topic');
  const search = document.getElementById('posts-search');
  const clearBtn = document.querySelector('.posts-hero .posts-hero__clear');
  const countEl = section.querySelector('.posts__count');
  const countLabel = section.querySelector('.posts__count-label');
  const empty = section.querySelector('.posts__empty');
  const pager = section.querySelector('.posts__pagination');
  const pagesWrap = section.querySelector('.posts__pages');
  const prevBtn = section.querySelector('.posts__page--prev');
  const nextBtn = section.querySelector('.posts__page--next');
  const bar = section.querySelector('.posts__bar');

  const state = { cat: 'all', q: '', page: 1 };

  /* ---------- Counts ---------- */
  section.querySelectorAll('[data-count-for]').forEach((el) => {
    const cat = el.dataset.countFor;
    el.textContent = cat === 'all' ? cards.length : cards.filter((c) => c.dataset.category === cat).length;
  });

  const matches = (card) => {
    if (state.cat !== 'all' && card.dataset.category !== state.cat) return false;
    if (state.q) {
      const words = state.q.toLowerCase().split(/\s+/).filter(Boolean);
      return words.every((w) => card.dataset.search.includes(w));
    }
    return true;
  };

  /* ---------- Pagination buttons ---------- */
  const pageList = (current, total) => {
    // 1 … 4 5 6 … 10 style list
    if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
    const list = [1];
    const start = Math.max(2, current - 1);
    const end = Math.min(total - 1, current + 1);
    if (start > 2) list.push('…');
    for (let i = start; i <= end; i++) list.push(i);
    if (end < total - 1) list.push('…');
    list.push(total);
    return list;
  };

  const renderPager = (total) => {
    pager.hidden = total <= 1;
    pagesWrap.innerHTML = '';
    pageList(state.page, total).forEach((p) => {
      if (p === '…') {
        const span = document.createElement('span');
        span.className = 'posts__page posts__page--dots';
        span.setAttribute('aria-hidden', 'true');
        span.textContent = '…';
        pagesWrap.appendChild(span);
        return;
      }
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'posts__page';
      btn.textContent = p;
      btn.setAttribute('aria-label', `Page ${p}`);
      if (p === state.page) {
        btn.classList.add('is-current');
        btn.setAttribute('aria-current', 'page');
      }
      btn.addEventListener('click', () => goTo(p));
      pagesWrap.appendChild(btn);
    });
    prevBtn.disabled = state.page <= 1;
    nextBtn.disabled = state.page >= total;
  };

  /* ---------- Render ---------- */
  const render = () => {
    const matched = cards.filter(matches);
    const totalPages = Math.max(1, Math.ceil(matched.length / PER_PAGE));
    state.page = Math.min(Math.max(state.page, 1), totalPages);

    const start = (state.page - 1) * PER_PAGE;
    const visible = matched.slice(start, start + PER_PAGE);

    cards.forEach((c) => { c.hidden = !visible.includes(c); });

    countEl.textContent = matched.length;
    countLabel.textContent = matched.length === 1 ? 'article' : 'articles';
    empty.hidden = matched.length > 0;
    grid.hidden = matched.length === 0;

    // Active states everywhere
    tabs.forEach((t) => {
      const on = t.dataset.cat === state.cat;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
    sideCats.forEach((b) => b.classList.toggle('is-active', b.dataset.cat === state.cat));
    topicBtns.forEach((b) => b.classList.toggle('is-active', b.dataset.cat === state.cat));

    renderPager(totalPages);
    syncUrl();
  };

  const scrollToList = () => {
    bar.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  const goTo = (page) => {
    state.page = page;
    render();
    scrollToList();
  };

  const setCat = (cat, scroll = false) => {
    state.cat = cat;
    state.page = 1;
    render();
    if (scroll) scrollToList();
  };

  const setSearch = (value, doRender = true) => {
    search.value = value;
    state.q = value.trim();
    clearBtn.hidden = !value;
    state.page = 1;
    if (doRender) render();
  };

  /* ---------- URL sync ---------- */
  const syncUrl = () => {
    const params = new URLSearchParams();
    if (state.cat !== 'all') params.set('cat', state.cat);
    if (state.q) params.set('q', state.q);
    if (state.page > 1) params.set('page', state.page);
    const query = params.toString();
    try {
      window.history.replaceState(null, '', `${window.location.pathname}${query ? `?${query}` : ''}`);
    } catch (err) { /* file:// may block this */ }
  };

  const readUrl = () => {
    const params = new URLSearchParams(window.location.search);
    const cat = params.get('cat');
    if (cat && Array.from(tabs).some((t) => t.dataset.cat === cat)) state.cat = cat;
    const q = params.get('q');
    if (q) setSearch(q, false);
    const page = parseInt(params.get('page'), 10);
    if (page > 1) state.page = page;
  };

  /* ---------- Events ---------- */
  tabs.forEach((t) => t.addEventListener('click', () => setCat(t.dataset.cat)));
  sideCats.forEach((b) => b.addEventListener('click', () => setCat(b.dataset.cat, true)));
  topicBtns.forEach((b) => b.addEventListener('click', () => setCat(b.dataset.cat, true)));

  tagBtns.forEach((b) => b.addEventListener('click', () => {
    state.cat = 'all';
    setSearch(b.dataset.search);
    scrollToList();
  }));

  let timer;
  search.addEventListener('input', () => {
    clearBtn.hidden = !search.value;
    clearTimeout(timer);
    timer = setTimeout(() => setSearch(search.value), 200);
  });

  search.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      setSearch(search.value);
      scrollToList();
    }
    if (e.key === 'Escape' && search.value) setSearch('');
  });

  clearBtn.addEventListener('click', () => {
    setSearch('');
    search.focus();
  });

  prevBtn.addEventListener('click', () => goTo(state.page - 1));
  nextBtn.addEventListener('click', () => goTo(state.page + 1));

  section.querySelector('.posts__empty-reset').addEventListener('click', () => {
    state.cat = 'all';
    setSearch('');
  });

  /* ---------- Sidebar newsletter (demo) ---------- */
  const news = section.querySelector('.posts__news-form');
  if (news) {
    const input = news.querySelector('.posts__news-input');
    const msg = news.querySelector('.posts__news-msg');
    news.addEventListener('submit', (e) => {
      const ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(input.value.trim());
      input.setAttribute('aria-invalid', ok ? 'false' : 'true');
      if (!ok) {
        e.preventDefault();
        msg.textContent = 'Please enter a valid email address.';
        input.focus();
        return;
      }
      if ((news.getAttribute('action') || '#') !== '#') return; // real provider
      e.preventDefault();
      msg.textContent = "You're in! Watch your inbox for the next tutorial.";
      news.reset();
    });
  }

  readUrl();
  render();
}


/* ==========================================================================
   15. Single post page (post.html)
   ========================================================================== */
function initArticlePage() {
  const section = document.querySelector('.article');
  if (!section) return;

  const content = section.querySelector('.article__content');

  /* ---------- Copy buttons on code blocks ---------- */
  section.querySelectorAll('.article__code').forEach((block) => {
    const btn = block.querySelector('.article__copy');
    const label = block.querySelector('.article__copy-text');
    const code = block.querySelector('pre code');
    if (!btn || !code) return;
    btn.addEventListener('click', async () => {
      const ok = await copyToClipboard(code.textContent);
      flashButton(btn, label, ok, 'Copied!', 'Copy');
    });
  });

  /* ---------- Share links ---------- */
  const pageUrl = window.location.href.split('#')[0];
  const title = document.title;
  const u = encodeURIComponent(pageUrl);
  const t = encodeURIComponent(title);
  const links = {
    x: `https://twitter.com/intent/tweet?url=${u}&text=${t}`,
    linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${u}`,
    whatsapp: `https://wa.me/?text=${t}%20${u}`,
  };
  section.querySelectorAll('[data-share-net]').forEach((a) => {
    a.href = links[a.dataset.shareNet] || '#';
  });

  section.querySelectorAll('[data-copy-link]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const ok = await copyToClipboard(pageUrl);
      if (btn.classList.contains('article__rail-btn')) {
        btn.classList.toggle('is-copied', ok);
        btn.setAttribute('aria-label', ok ? 'Link copied' : 'Copy link');
        setTimeout(() => {
          btn.classList.remove('is-copied');
          btn.setAttribute('aria-label', 'Copy link');
        }, 2000);
      } else {
        flashButton(btn, btn, ok, 'Link copied!', 'Copy link');
      }
    });
  });

  /* ---------- Mobile TOC: close after choosing a section ---------- */
  const mobileToc = section.querySelector('.article__toc-mobile');
  if (mobileToc) {
    mobileToc.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => { mobileToc.open = false; });
    });
  }

  /* ---------- TOC highlight + reading progress ---------- */
  const tocLinks = Array.from(section.querySelectorAll('.article__toc-link'));
  const headings = tocLinks
    .map((l) => document.querySelector(l.getAttribute('href')))
    .filter(Boolean);
  const topBar = document.querySelector('.snip-progress__bar');
  const tocBar = section.querySelector('.article__toc-progress span');

  let ticking = false;
  const update = () => {
    // Progress through the article text only (not the comments/footer)
    if (content) {
      const rect = content.getBoundingClientRect();
      const total = rect.height - window.innerHeight * 0.5;
      const read = Math.min(Math.max(-rect.top + window.innerHeight * 0.3, 0), Math.max(total, 1));
      const p = total > 0 ? read / total : 0;
      if (topBar) topBar.style.transform = `scaleX(${p})`;
      if (tocBar) tocBar.style.transform = `scaleX(${p})`;
    }

    if (headings.length) {
      const line = window.innerHeight * 0.35;
      let current = headings[0];
      headings.forEach((h) => {
        if (h.getBoundingClientRect().top - line <= 0) current = h;
      });
      tocLinks.forEach((l) => l.classList.toggle('is-active', l.getAttribute('href') === `#${current.id}`));
    }
    ticking = false;
  };

  window.addEventListener('scroll', () => {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(update);
    }
  }, { passive: true });
  window.addEventListener('resize', update);
  update();

  /* ---------- Comments (shared with the snippet page) ---------- */
  initSnippetComments(section);
}


/* ==========================================================================
   16. Case study page (project.html)
   ========================================================================== */
function initCaseStudy() {
  /* ---------- TOC highlight ---------- */
  const caseSection = document.querySelector('.case');
  if (caseSection) {
    const links = Array.from(caseSection.querySelectorAll('.case__toc-link'));
    const blocks = links.map((l) => document.querySelector(l.getAttribute('href'))).filter(Boolean);
    if (blocks.length) {
      let ticking = false;
      const spy = () => {
        const line = window.innerHeight * 0.35;
        let current = blocks[0];
        blocks.forEach((b) => {
          if (b.getBoundingClientRect().top - line <= 0) current = b;
        });
        links.forEach((l) => l.classList.toggle('is-active', l.getAttribute('href') === `#${current.id}`));
        ticking = false;
      };
      window.addEventListener('scroll', () => {
        if (!ticking) {
          ticking = true;
          requestAnimationFrame(spy);
        }
      }, { passive: true });
      spy();
    }
  }

  /* ---------- Gallery lightbox ---------- */
  const gallery = document.querySelector('.case-gallery');
  if (!gallery) return;

  const openers = Array.from(gallery.querySelectorAll('.case-gallery__open'));
  const box = gallery.querySelector('.case-lightbox');
  if (!openers.length || !box) return;

  const img = box.querySelector('.case-lightbox__img');
  const caption = box.querySelector('.case-lightbox__caption');
  const count = box.querySelector('.case-lightbox__count');
  const closeBtn = box.querySelector('.case-lightbox__close');
  const prevBtn = box.querySelector('.case-lightbox__nav--prev');
  const nextBtn = box.querySelector('.case-lightbox__nav--next');
  const backdrop = box.querySelector('.case-lightbox__backdrop');

  const items = openers.map((btn) => {
    const pic = btn.querySelector('img');
    const cap = btn.closest('figure').querySelector('figcaption');
    return { src: pic.getAttribute('src'), alt: pic.getAttribute('alt'), caption: cap ? cap.textContent : '' };
  });

  let index = 0;
  let lastFocus = null;

  const show = (i) => {
    index = (i + items.length) % items.length;
    const item = items[index];
    img.src = item.src;
    img.alt = item.alt;
    caption.textContent = item.caption;
    count.textContent = `${index + 1} / ${items.length}`;
    // replay the zoom-in animation
    img.style.animation = 'none';
    void img.offsetWidth;
    img.style.animation = '';
  };

  const open = (i) => {
    lastFocus = document.activeElement;
    show(i);
    box.hidden = false;
    document.body.classList.add('menu-open');
    closeBtn.focus();
  };

  const close = () => {
    box.hidden = true;
    document.body.classList.remove('menu-open');
    if (lastFocus) lastFocus.focus();
  };

  openers.forEach((btn, i) => btn.addEventListener('click', () => open(i)));
  closeBtn.addEventListener('click', close);
  backdrop.addEventListener('click', close);
  prevBtn.addEventListener('click', () => show(index - 1));
  nextBtn.addEventListener('click', () => show(index + 1));

  document.addEventListener('keydown', (e) => {
    if (box.hidden) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') show(index - 1);
    if (e.key === 'ArrowRight') show(index + 1);
    if (e.key === 'Tab') {
      // keep focus inside the viewer
      const focusable = [closeBtn, prevBtn, nextBtn];
      const at = focusable.indexOf(document.activeElement);
      e.preventDefault();
      const next = e.shiftKey ? (at <= 0 ? focusable.length - 1 : at - 1) : (at + 1) % focusable.length;
      focusable[next].focus();
    }
  });

  // Swipe left / right on touch screens
  let startX = null;
  box.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
  box.addEventListener('touchend', (e) => {
    if (startX === null) return;
    const dx = e.changedTouches[0].clientX - startX;
    if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
    startX = null;
  });
}