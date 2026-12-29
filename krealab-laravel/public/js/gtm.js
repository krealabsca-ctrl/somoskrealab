/* Arranque de Google Tag Manager (equivale al fragmento oficial en línea). */
(() => {
  const id = document.currentScript?.dataset.gtmId;
  if (!id) return;
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });
  const s = document.createElement('script');
  s.async = true;
  s.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(id);
  document.head.appendChild(s);
})();
