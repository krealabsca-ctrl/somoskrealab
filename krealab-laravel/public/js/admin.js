/* Krealab — interacciones del panel (sin scripts en línea, compatible con la CSP). */
(() => {
  'use strict';
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => Array.from(el.querySelectorAll(s));

  /* Menú lateral en móvil */
  const side = $('#admSide');
  $('#admMenu')?.addEventListener('click', (e) => { e.stopPropagation(); side?.classList.toggle('open'); });
  document.addEventListener('click', (e) => {
    if (side?.classList.contains('open') && !side.contains(e.target)) side.classList.remove('open');
  });

  /* Toast que se oculta solo */
  $$('[data-autohide]').forEach((t) => setTimeout(() => {
    t.classList.add('out');
    setTimeout(() => t.remove(), 400);
  }, 3800));

  /* Selects que envían el formulario al cambiar */
  $$('[data-autosubmit]').forEach((s) => s.addEventListener('change', () => s.form?.requestSubmit()));

  /* Confirmación antes de eliminar */
  const dialog = $('#admConfirm');
  $$('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (form.dataset.confirmed === '1') return;
      e.preventDefault();
      if (!dialog?.showModal) {
        if (window.confirm(form.dataset.confirm)) { form.dataset.confirmed = '1'; form.submit(); }
        return;
      }
      $('#admConfirmTitle').textContent = form.dataset.confirm;
      $('#admConfirmText').textContent = form.dataset.confirmText || 'Esta acción no se puede deshacer.';
      dialog.returnValue = '';
      dialog.showModal();
      dialog.addEventListener('close', function onClose() {
        dialog.removeEventListener('close', onClose);
        if (dialog.returnValue === 'ok') { form.dataset.confirmed = '1'; form.submit(); }
      });
    });
  });

  /* Evitar doble envío */
  $$('form').forEach((f) => f.addEventListener('submit', () => {
    if (f.dataset.confirm && f.dataset.confirmed !== '1') return;
    setTimeout(() => $$('button[type="submit"], button:not([type])', f).forEach((b) => { b.disabled = true; }), 0);
  }));

  /* ---------- Formulario de proyecto ---------- */
  const preview = $('#admPreview');
  if (!preview) return;

  const pvTitle = $('#pvTitle');
  const pvMeta = $('#pvMeta');
  const pvCat = $('#pvCategory');
  const pvImg = $('#admPreviewImg');
  const pvPh = $('#admPreviewPh');
  const field = (name) => $(`[name="${name}"]`);

  const updateText = () => {
    const title = field('title').value.trim();
    pvTitle.textContent = title || 'Título del proyecto';
    if (!pvImg.src || pvImg.hidden) pvPh.textContent = (title.charAt(0) || 'K').toUpperCase();
    pvMeta.textContent = [field('client').value.trim(), field('year').value.trim()].filter(Boolean).join(' · ');
    const cat = $('[name="category"]:checked');
    if (cat) pvCat.textContent = cat.dataset.label;
    preview.classList.toggle('featured', !!$('[name="is_featured"]')?.checked);
  };
  $$('[data-preview]').forEach((el) => el.addEventListener('input', updateText));
  $$('[data-preview]').forEach((el) => el.addEventListener('change', updateText));
  updateText();

  /* Contador de caracteres */
  $$('[data-count-for]').forEach((c) => {
    const ta = document.getElementById(c.dataset.countFor);
    const max = Number(ta.getAttribute('maxlength'));
    const upd = () => {
      c.textContent = `${ta.value.length}/${max}`;
      c.classList.toggle('near', ta.value.length > max * 0.9);
    };
    ta.addEventListener('input', upd);
    upd();
  });

  /* Imagen: arrastrar, validar y previsualizar */
  const drop = $('#admDrop');
  const file = $('#admFile');
  const fileName = $('#admFileName');
  const remove = $('#admRemoveImage');
  const initial = preview.dataset.initialImg || '';
  const MAX = 6 * 1024 * 1024;

  const showImg = (src) => {
    if (src) { pvImg.src = src; pvImg.hidden = false; pvPh.hidden = true; }
    else { pvImg.removeAttribute('src'); pvImg.hidden = true; pvPh.hidden = false; updateText(); }
  };

  file?.addEventListener('change', () => {
    const f = file.files?.[0];
    if (!f) { fileName.textContent = ''; showImg(remove?.checked ? '' : initial); return; }
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type)) {
      fileName.textContent = 'Formato no permitido (usa JPG, PNG o WebP)';
      file.value = '';
      return;
    }
    if (f.size > MAX) {
      fileName.textContent = 'La imagen pesa más de 6 MB';
      file.value = '';
      return;
    }
    fileName.textContent = `${f.name} · ${(f.size / 1024 / 1024).toFixed(1)} MB`;
    if (remove) remove.checked = false;
    showImg(URL.createObjectURL(f));
  });
  remove?.addEventListener('change', () => {
    if (remove.checked) { file.value = ''; fileName.textContent = ''; showImg(''); }
    else showImg(initial);
  });
  ['dragenter', 'dragover'].forEach((ev) => drop?.addEventListener(ev, () => drop.classList.add('drag')));
  ['dragleave', 'drop'].forEach((ev) => drop?.addEventListener(ev, () => drop.classList.remove('drag')));
})();

/* ---------- Formulario de artículo del blog ---------- */
(() => {
  const form = document.getElementById('postForm');
  if (!form) return;
  const $ = (s) => form.querySelector(s);

  // Contadores de caracteres
  form.querySelectorAll('[data-count-for]').forEach((c) => {
    const el = document.getElementById(c.dataset.countFor);
    const max = Number(el.getAttribute('maxlength'));
    const upd = () => { c.textContent = `${el.value.length}/${max}`; c.classList.toggle('near', el.value.length > max * 0.9); };
    el.addEventListener('input', upd); upd();
  });

  // Nombre del archivo elegido
  form.querySelectorAll('[data-file-name]').forEach((inp) => inp.addEventListener('change', () => {
    const f = inp.files?.[0];
    document.getElementById(inp.dataset.fileName).textContent = f ? `${f.name} · ${(f.size / 1048576).toFixed(1)} MB` : '';
  }));

  const title = $('#pTitle'), slug = $('#pSlug'), body = $('#pBody'), kw = $('#pKeyword');
  const mTitle = $('#pMetaTitle'), mDesc = $('#pMetaDesc'), excerpt = $('#pExcerpt');
  const slugify = (s) => s.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase()
    .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 160);

  slug.addEventListener('input', () => { slug.dataset.touched = '1'; });
  const plain = () => body.value.replace(/[#*_>`\[\]()-]/g, ' ').replace(/\s+/g, ' ').trim();

  const update = () => {
    if (!slug.dataset.touched) slug.value = slugify(title.value);
    const words = plain() ? plain().split(' ').length : 0;
    document.getElementById('pWords').textContent = `${words} palabras · ${Math.max(1, Math.ceil(words / 220))} min de lectura`;

    const t = (mTitle.value || title.value || 'Título del artículo') + ' | Krealab';
    const d = mDesc.value || excerpt.value || plain().slice(0, 155);
    document.getElementById('serpTitle').textContent = t;
    document.getElementById('serpDesc').textContent = d || 'La descripción aparecerá aquí.';
    document.getElementById('serpUrl').textContent = form.dataset.baseUrl + (slug.value || '…');

    const k = kw.value.trim().toLowerCase();
    const has = (s) => k && s.toLowerCase().includes(k);
    const checks = [
      [!!k, 'Definiste una palabra clave'],
      [has(title.value), 'La palabra clave está en el título'],
      [has(slug.value.replace(/-/g, ' ')), 'La palabra clave está en la URL'],
      [has(d), 'La palabra clave está en la descripción'],
      [has(body.value.slice(0, 600)), 'Aparece al inicio del artículo'],
      [/^##\s/m.test(body.value), 'Usa subtítulos (##)'],
      [d.length >= 120 && d.length <= 160, 'Descripción entre 120 y 160 caracteres'],
      [t.length <= 65, 'Título SEO de 65 caracteres o menos'],
      [words >= 800, 'Al menos 800 palabras'],
      [/\]\(\/|\]\(https?:\/\/(www\.)?somoskrealab/.test(body.value), 'Enlaza a otra página de Krealab'],
    ];
    document.getElementById('seoChecks').innerHTML = checks
      .map(([ok, txt]) => `<li class="${ok ? 'ok' : ''}">${txt}</li>`).join('');
  };
  [title, slug, body, kw, mTitle, mDesc, excerpt].forEach((el) => el.addEventListener('input', update));
  update();
})();
