/* ============================================================
   KREALAB — interacciones, animaciones y portafolio editable
   ============================================================ */
(() => {
  'use strict';

  /* ---------- 0. Año footer ---------- */
  document.getElementById('year').textContent = new Date().getFullYear();

  /* ---------- 1. Loader ---------- */
  const loader = document.getElementById('loader');
  const loaderBar = document.getElementById('loaderBar');
  const loaderPct = document.getElementById('loaderPct');
  let p = 0;
  const tick = setInterval(() => {
    p += Math.random() * 18;
    if (p >= 100) { p = 100; clearInterval(tick); }
    loaderBar.style.width = p + '%';
    loaderPct.textContent = Math.floor(p) + '%';
    if (p === 100) {
      setTimeout(() => {
        loader.classList.add('done');
        document.querySelector('.hero-title')?.classList.add('in');
      }, 350);
    }
  }, 140);

  /* ---------- 2. Custom cursor ---------- */
  const cursor = document.getElementById('cursor');
  const dot = document.getElementById('cursorDot');
  let cx = 0, cy = 0, tx = 0, ty = 0;
  if (cursor && window.matchMedia('(min-width:900px)').matches) {
    window.addEventListener('mousemove', e => {
      tx = e.clientX; ty = e.clientY;
      dot.style.transform = `translate(${tx}px,${ty}px) translate(-50%,-50%)`;
    });
    const render = () => {
      cx += (tx - cx) * 0.18; cy += (ty - cy) * 0.18;
      cursor.style.transform = `translate(${cx}px,${cy}px) translate(-50%,-50%)`;
      requestAnimationFrame(render);
    };
    render();
    document.addEventListener('mouseover', e => {
      if (e.target.closest('[data-cursor="hover"], a, button')) cursor.classList.add('grow');
    });
    document.addEventListener('mouseout', e => {
      if (e.target.closest('[data-cursor="hover"], a, button')) cursor.classList.remove('grow');
    });
  }

  /* ---------- 3. Nav scroll + progress ---------- */
  const nav = document.getElementById('nav');
  const progress = document.getElementById('scrollProgress');
  const onScroll = () => {
    nav.classList.toggle('scrolled', window.scrollY > 40);
    const h = document.documentElement.scrollHeight - window.innerHeight;
    progress.style.width = (window.scrollY / h) * 100 + '%';
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- 4. Mobile nav ---------- */
  const toggle = document.getElementById('navToggle');
  const links = document.querySelector('.nav-links');
  toggle?.addEventListener('click', () => {
    toggle.classList.toggle('open');
    links.classList.toggle('open');
  });
  links?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
    toggle.classList.remove('open'); links.classList.remove('open');
  }));

  /* ---------- 5. Split words for reveal-words ---------- */
  document.querySelectorAll('.reveal-words').forEach(el => {
    const words = el.textContent.trim().split(/\s+/);
    el.innerHTML = words.map((w, i) =>
      `<span class="word" style="transition-delay:${i * 0.05}s">${w}</span>`).join(' ');
  });

  /* ---------- 6. Intersection reveals ---------- */
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    });
  }, { threshold: 0.18 });
  document.querySelectorAll('.reveal, .reveal-words, .cta-title, .work-card').forEach(el => io.observe(el));

  /* ---------- 7. Count-up stats (de 1 al valor) ---------- */
  const countIO = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const el = e.target, target = +el.dataset.count;
      const t0 = performance.now(), dur = 1800;
      const run = (now) => {
        const k = Math.min((now - t0) / dur, 1);
        el.textContent = Math.round(1 + (target - 1) * (1 - Math.pow(1 - k, 3)));
        if (k < 1) requestAnimationFrame(run);
      };
      requestAnimationFrame(run); countIO.unobserve(el);
    });
  }, { threshold: 0.6 });
  document.querySelectorAll('.num[data-count]').forEach(el => countIO.observe(el));

  /* ---------- 8. Hero orb parallax ---------- */
  const orb = document.getElementById('heroOrb');
  if (orb) window.addEventListener('mousemove', e => {
    const x = (e.clientX / window.innerWidth - 0.5) * 30;
    const y = (e.clientY / window.innerHeight - 0.5) * 30;
    orb.style.transform = `translate(${x}px,${y}px)`;
  });

  /* ---------- 8b. Modal de contacto ---------- */
  const cOverlay = document.getElementById('contactOverlay');
  const cForm = document.getElementById('contactForm');
  const cWrap = document.getElementById('contactFormWrap');
  const cOk = document.getElementById('contactOk');
  const cErr = document.getElementById('contactErr');
  const cBtn = document.getElementById('contactSubmit');
  const openContact = () => {
    cWrap.hidden = false; cOk.hidden = true; cErr.hidden = true;
    cOverlay.classList.add('open'); document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('cNombre').focus(), 50);
  };
  const closeContact = () => { cOverlay.classList.remove('open'); document.body.style.overflow = ''; };
  document.querySelectorAll('[data-open-contact]').forEach(b => b.addEventListener('click', openContact));
  document.getElementById('contactClose').addEventListener('click', closeContact);
  document.getElementById('contactDone').addEventListener('click', closeContact);
  cOverlay.addEventListener('click', e => { if (e.target === cOverlay) closeContact(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeContact(); });
  cForm.addEventListener('submit', async e => {
    e.preventDefault();
    cErr.hidden = true; cBtn.disabled = true;
    const label = cBtn.innerHTML; cBtn.textContent = 'Enviando…';
    try {
      const res = await fetch('contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(Object.fromEntries(new FormData(cForm).entries())),
      });
      if (!res.ok) throw new Error(res.status);
      cForm.reset(); cWrap.hidden = true; cOk.hidden = false;
    } catch { cErr.hidden = false; }
    cBtn.disabled = false; cBtn.innerHTML = label;
  });

  /* ---------- 9. Go up ---------- */
  document.getElementById('goUp')?.addEventListener('click', () =>
    window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ============================================================
     10. PORTAFOLIO — datos + render + admin (localStorage)
     ============================================================ */
  const KEY = 'krealab_portfolio_v1';

  const SEED = [
    { id: 's1', title: 'Nova Identity', client: 'Nova Tech', category: 'Branding', year: '2025', desc: 'Sistema de marca completo para una startup de IA.', img: '' },
    { id: 's2', title: 'Razer Store', client: 'Razer', category: 'Web', year: '2025', desc: 'E-commerce de alto rendimiento con animaciones.', img: '' },
    { id: 's3', title: 'Themis App', client: 'Themis Legal', category: 'Web', year: '2024', desc: 'App móvil para gestión de casos legales.', img: '' },
    { id: 's4', title: 'AEVA Launch', client: 'AEVA', category: 'Marketing', year: '2025', desc: 'Campaña de lanzamiento multicanal.', img: '' },
    { id: 's5', title: 'CHR Tower', client: 'CHR Innovations', category: '3D', year: '2024', desc: 'Visualización arquitectónica fotorrealista.', img: '' },
    { id: 's6', title: 'Profit Saloon', client: 'Profit', category: 'Branding', year: '2025', desc: 'Identidad visual para barbería premium.', img: '' },
  ];

  const load = () => {
    try { const raw = localStorage.getItem(KEY); return raw ? JSON.parse(raw) : SEED.slice(); }
    catch { return SEED.slice(); }
  };
  const save = (data) => localStorage.setItem(KEY, JSON.stringify(data));
  let items = load();

  const grid = document.getElementById('workGrid');
  let currentFilter = 'all';

  function renderGrid() {
    const list = currentFilter === 'all' ? items : items.filter(i => i.category === currentFilter);
    if (!list.length) {
      grid.innerHTML = `<div class="work-empty">No hay proyectos en esta categoría todavía.<br>Usa <strong>+ Administrar portafolio</strong> para subir uno.</div>`;
      return;
    }
    grid.innerHTML = list.map(i => {
      const thumb = i.img
        ? `<div class="thumb" style="background-image:url('${i.img}')"></div>`
        : `<div class="thumb placeholder"><span>${(i.title || '?').charAt(0)}</span></div>`;
      return `
      <article class="work-card in" data-id="${i.id}">
        ${thumb}
        <button class="del" data-del="${i.id}" title="Eliminar">✕</button>
        <div class="overlay">
          <span class="cat">${labelFor(i.category)}</span>
          <h3>${esc(i.title)}</h3>
          <p class="meta">${esc(i.client || '')}${i.client && i.year ? ' · ' : ''}${esc(i.year || '')}</p>
          <p class="desc">${esc(i.desc || '')}</p>
        </div>
      </article>`;
    }).join('');
    // animar entrada
    requestAnimationFrame(() => grid.querySelectorAll('.work-card').forEach(c => c.classList.add('in')));
  }

  const labelFor = c => ({ Branding: 'Branding', Web: 'Web & Apps', Marketing: 'Marketing', '3D': '3D' }[c] || c);
  const esc = s => String(s || '').replace(/[&<>"]/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[m]));

  // Filtros
  document.getElementById('workFilters').addEventListener('click', e => {
    const btn = e.target.closest('.filter'); if (!btn) return;
    document.querySelectorAll('.filter').forEach(f => f.classList.remove('active'));
    btn.classList.add('active');
    currentFilter = btn.dataset.filter;
    renderGrid();
  });

  // Eliminar desde la tarjeta
  grid.addEventListener('click', e => {
    const del = e.target.closest('[data-del]'); if (!del) return;
    e.stopPropagation();
    if (confirm('¿Eliminar este proyecto?')) {
      items = items.filter(i => i.id !== del.dataset.del);
      save(items); renderGrid(); renderAdminList(); updateCount();
    }
  });

  renderGrid();

  /* ---------- Admin panel ---------- */
  const overlay = document.getElementById('adminOverlay');
  const openAdmin = () => { overlay.classList.add('open'); renderAdminList(); updateCount(); document.body.style.overflow = 'hidden'; };
  const closeAdmin = () => { overlay.classList.remove('open'); document.body.style.overflow = ''; };
  document.getElementById('adminToggle').addEventListener('click', openAdmin);
  document.getElementById('adminClose').addEventListener('click', closeAdmin);
  overlay.addEventListener('click', e => { if (e.target === overlay) closeAdmin(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeAdmin(); });

  // Imagen → resize → dataURL
  const imgInput = document.getElementById('pImage');
  const fileHint = document.getElementById('fileHint');
  const adminPreview = document.getElementById('adminPreview');
  let pendingImg = '';

  imgInput.addEventListener('change', () => {
    const file = imgInput.files[0]; if (!file) return;
    fileHint.textContent = 'Procesando ' + file.name + '…';
    resizeImage(file, 1200, 0.82).then(dataUrl => {
      pendingImg = dataUrl;
      adminPreview.classList.add('show');
      adminPreview.innerHTML = `<img src="${dataUrl}" alt="preview" />`;
      fileHint.textContent = file.name + ' ✓';
    }).catch(() => { fileHint.textContent = 'No se pudo procesar la imagen.'; });
  });

  function resizeImage(file, maxW, quality) {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = () => {
        const img = new Image();
        img.onload = () => {
          const scale = Math.min(1, maxW / img.width);
          const c = document.createElement('canvas');
          c.width = img.width * scale; c.height = img.height * scale;
          c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
          resolve(c.toDataURL('image/jpeg', quality));
        };
        img.onerror = reject; img.src = reader.result;
      };
      reader.onerror = reject; reader.readAsDataURL(file);
    });
  }

  // Guardar proyecto
  const form = document.getElementById('adminForm');
  form.addEventListener('submit', e => {
    e.preventDefault();
    const item = {
      id: 'p' + Date.now(),
      title: document.getElementById('pTitle').value.trim(),
      client: document.getElementById('pClient').value.trim(),
      category: document.getElementById('pCategory').value,
      year: document.getElementById('pYear').value.trim(),
      desc: document.getElementById('pDesc').value.trim(),
      img: pendingImg,
    };
    if (!item.title) return;
    items.unshift(item);
    try { save(items); }
    catch { alert('Almacenamiento lleno. Exporta y elimina algunos proyectos con imágenes grandes.'); }
    resetForm();
    renderGrid(); renderAdminList(); updateCount();
  });

  function resetForm() {
    form.reset(); pendingImg = '';
    adminPreview.classList.remove('show'); adminPreview.innerHTML = '';
    fileHint.textContent = 'Arrastra o selecciona una imagen (se redimensiona automáticamente)';
  }
  document.getElementById('resetForm').addEventListener('click', resetForm);

  // Lista admin
  const adminList = document.getElementById('adminList');
  function renderAdminList() {
    if (!items.length) { adminList.innerHTML = '<p style="color:var(--muted);font-size:.9rem">Aún no hay proyectos.</p>'; return; }
    adminList.innerHTML = items.map(i => {
      const t = i.img
        ? `<div class="ai-thumb" style="background-image:url('${i.img}')"></div>`
        : `<div class="ai-thumb ph">${(i.title || '?').charAt(0)}</div>`;
      return `<div class="admin-item">
        ${t}
        <div class="ai-info"><b>${esc(i.title)}</b><small>${labelFor(i.category)} · ${esc(i.client || '—')} · ${esc(i.year || '—')}</small></div>
        <button class="ai-del" data-aidel="${i.id}" title="Eliminar">🗑</button>
      </div>`;
    }).join('');
  }
  adminList.addEventListener('click', e => {
    const d = e.target.closest('[data-aidel]'); if (!d) return;
    items = items.filter(i => i.id !== d.dataset.aidel);
    save(items); renderAdminList(); renderGrid(); updateCount();
  });

  const updateCount = () => { document.getElementById('countItems').textContent = items.length; };

  // Export / Import
  document.getElementById('exportBtn').addEventListener('click', () => {
    const blob = new Blob([JSON.stringify(items, null, 2)], { type: 'application/json' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'krealab-portafolio.json';
    a.click(); URL.revokeObjectURL(a.href);
  });
  document.getElementById('importInput').addEventListener('change', e => {
    const file = e.target.files[0]; if (!file) return;
    const r = new FileReader();
    r.onload = () => {
      try {
        const data = JSON.parse(r.result);
        if (!Array.isArray(data)) throw 0;
        items = data; save(items); renderGrid(); renderAdminList(); updateCount();
        alert('Portafolio importado: ' + data.length + ' proyectos.');
      } catch { alert('Archivo JSON inválido.'); }
    };
    r.readAsText(file);
  });
})();
