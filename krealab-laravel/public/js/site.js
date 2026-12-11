/* Krealab — interacciones del sitio público (sin dependencias). */
(() => {
  'use strict';
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => Array.from(el.querySelectorAll(s));
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Loader ---------- */
  const loader = $('#loader');
  const bar = $('#loaderBar');
  const pct = $('#loaderPct');
  let p = 0;
  const finish = () => {
    loader?.classList.add('done');
    $('.hero-title')?.classList.add('in');
  };
  if (reduced) {
    finish();
  } else {
    const tick = setInterval(() => {
      p = Math.min(100, p + Math.random() * 18);
      if (bar) bar.style.width = p + '%';
      if (pct) pct.textContent = Math.floor(p) + '%';
      if (p >= 100) {
        clearInterval(tick);
        setTimeout(finish, 350);
      }
    }, 140);
  }

  /* ---------- Cursor personalizado ---------- */
  const cursor = $('#cursor');
  const dot = $('#cursorDot');
  if (cursor && dot && window.matchMedia('(min-width:900px)').matches) {
    let cx = 0, cy = 0, tx = 0, ty = 0;
    window.addEventListener('mousemove', (e) => {
      tx = e.clientX; ty = e.clientY;
      dot.style.transform = `translate(${tx}px,${ty}px) translate(-50%,-50%)`;
    });
    const render = () => {
      cx += (tx - cx) * 0.18; cy += (ty - cy) * 0.18;
      cursor.style.transform = `translate(${cx}px,${cy}px) translate(-50%,-50%)`;
      requestAnimationFrame(render);
    };
    render();
    const hoverSel = '[data-cursor="hover"], a, button';
    document.addEventListener('mouseover', (e) => { if (e.target.closest(hoverSel)) cursor.classList.add('grow'); });
    document.addEventListener('mouseout', (e) => { if (e.target.closest(hoverSel)) cursor.classList.remove('grow'); });
  }

  /* ---------- Nav + barra de progreso ---------- */
  const nav = $('#nav');
  const progress = $('#scrollProgress');
  const onScroll = () => {
    nav?.classList.toggle('scrolled', window.scrollY > 40);
    const h = document.documentElement.scrollHeight - window.innerHeight;
    if (progress) progress.style.width = (h > 0 ? (window.scrollY / h) * 100 : 0) + '%';
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Menú móvil ---------- */
  const toggle = $('#navToggle');
  const links = $('.nav-links');
  toggle?.addEventListener('click', () => {
    toggle.classList.toggle('open');
    links?.classList.toggle('open');
  });
  $$('.nav-links a').forEach((a) => a.addEventListener('click', () => {
    toggle?.classList.remove('open');
    links?.classList.remove('open');
  }));

  /* ---------- Reveals ---------- */
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    });
  }, { threshold: 0.18 });
  $$('.reveal, .reveal-words, .cta-title').forEach((el) => io.observe(el));

  /* ---------- Contadores ---------- */
  const countIO = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      const el = e.target;
      const target = Number(el.dataset.count);
      const start = performance.now();
      const run = (now) => {
        const k = Math.min((now - start) / 1800, 1);
        el.textContent = String(Math.round(1 + (target - 1) * (1 - Math.pow(1 - k, 3))));
        if (k < 1) requestAnimationFrame(run);
      };
      requestAnimationFrame(run);
      countIO.unobserve(el);
    });
  }, { threshold: 0.6 });
  if (!reduced) $$('.num[data-count]').forEach((el) => { el.textContent = '1'; countIO.observe(el); });

  /* ---------- Parallax del orbe ---------- */
  const orb = $('#heroOrb');
  if (orb && !reduced) {
    window.addEventListener('mousemove', (e) => {
      const x = (e.clientX / window.innerWidth - 0.5) * 30;
      const y = (e.clientY / window.innerHeight - 0.5) * 30;
      orb.style.transform = `translate(${x}px,${y}px)`;
    });
  }

  /* ---------- Filtros del portafolio ---------- */
  const filters = $('#workFilters');
  const cards = $$('#workGrid .work-card');
  const empty = $('#workEmpty');
  filters?.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-filter]');
    if (!btn) return;
    $$('.filter', filters).forEach((b) => b.classList.toggle('active', b === btn));
    const f = btn.dataset.filter;
    let shown = 0;
    cards.forEach((c) => {
      const on = f === 'all' || c.dataset.category === f;
      c.classList.toggle('is-hidden', !on);
      if (on) shown++;
    });
    if (empty) empty.hidden = shown > 0;
  });

  /* ---------- Volver arriba ---------- */
  $('#goUp')?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ---------- Modal de contacto ---------- */
  const overlay = $('#contactOverlay');
  const form = $('#contactForm');
  const wrap = $('#contactFormWrap');
  const ok = $('#contactOk');
  const err = $('#contactErr');
  const errMsg = err?.querySelector('.msg');
  const errDefault = errMsg?.textContent || '';
  const submit = $('#contactSubmit');
  const submitLabel = submit?.querySelector('.label');
  const labelDefault = submitLabel?.textContent || '';
  let lastFocus = null;

  const open = () => {
    lastFocus = document.activeElement;
    wrap.hidden = false; ok.hidden = true; err.hidden = true;
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => $('#cNombre')?.focus(), 50);
  };
  const close = () => {
    overlay.classList.remove('open');
    document.body.style.overflow = '';
    lastFocus?.focus?.();
  };
  $$('[data-open-contact]').forEach((b) => b.addEventListener('click', open));
  $('#contactClose')?.addEventListener('click', close);
  $('#contactDone')?.addEventListener('click', close);
  overlay?.addEventListener('click', (e) => { if (e.target === overlay) close(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && overlay?.classList.contains('open')) close(); });

  // Si volvemos de un envío sin JS con errores, reabrimos el modal.
  if ($('.cta-flash.is-error')) open();

  const showError = (text) => {
    if (errMsg) errMsg.textContent = text || errDefault;
    err.hidden = false;
  };

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    err.hidden = true;

    // Validación del navegador primero (mensajes nativos en el idioma del usuario).
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    submit.disabled = true;
    submitLabel.textContent = form.dataset.msgSending;
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
      });
      if (res.ok) {
        form.reset();
        wrap.hidden = true;
        ok.hidden = false;
      } else {
        const data = await res.json().catch(() => ({}));
        if (res.status === 429) showError(form.dataset.msgRate);
        else if (data.error === 'too_many_links') showError(form.dataset.msgLinks);
        else if (data.error === 'invalid') showError(form.dataset.msgInvalid);
        else if (res.status === 419) { showError(); setTimeout(() => location.reload(), 1500); }
        else showError();
      }
    } catch {
      showError();
    } finally {
      submit.disabled = false;
      submitLabel.textContent = labelDefault;
      window.turnstile?.reset?.();
    }
  });
})();
