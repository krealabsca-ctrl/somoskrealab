# Krealab — Sitio web (estilo SOHub, marca Krealab)

Sitio de una sola página, oscuro y animado, inspirado en la estructura de sohub.digital
pero con los colores del logo Krealab (azul profundo → cian, gris "LAB").

## Archivos
- `index.html` — estructura y contenido (en español, listo para ofrecer al público).
- `styles.css` — diseño, paleta de marca y todas las animaciones.
- `script.js` — interacciones, animaciones y el sistema de portafolio editable.

## Cómo verlo
Solo abre `index.html` en el navegador. O sirve la carpeta:

```bash
python3 -m http.server 4599
# luego abre http://localhost:4599
```

## Secciones
1. **Hero** — "Tu historia construye nuestra historia".
2. **Marquee** — cinta animada de servicios.
3. **Estudio** — sobre Krealab + estadísticas con conteo animado.
4. **Trabajo / Portafolio** — galería con filtros y panel para subir proyectos.
5. **Servicios** — Identidad de Marca, Desarrollo Inteligente, Campañas de Marketing, Visualización 3D.
6. **Proceso** — Descubrimiento → Estrategia → Diseño & Build → Lanzamiento.
7. **CTA "No seas tímido"** + **Footer**.

## Animaciones incluidas
Loader con %, cursor personalizado, reveal por scroll, títulos que suben línea por
línea, conteo de números, parallax del orbe, barra de progreso, marquee, hover en
tarjetas y servicios.

## Portafolio: "subir todo lo que se tiene"
Haz clic en **"+ Administrar portafolio"** (sección Trabajo).

- **Subir un proyecto:** título, cliente, categoría, año, descripción e **imagen**.
  La imagen se redimensiona automáticamente y se guarda en el navegador (localStorage).
  No necesitas servidor.
- **Eliminar:** desde la lista del panel o pasando el cursor sobre la tarjeta (botón ✕).
- **Exportar JSON:** descarga un respaldo con todos tus proyectos.
- **Importar JSON:** carga el respaldo en cualquier navegador o computadora.

> Los proyectos viven en el navegador donde los subiste. Para publicarlos de forma
> permanente para todos los visitantes, exporta el JSON y, cuando quieras, lo
> convertimos en una versión con backend real (subida de archivos al servidor).

## Personalizar
- **Colores:** variables al inicio de `styles.css` (`:root`).
- **Email/teléfono/redes:** en el `<footer>` y la sección de contacto de `index.html`.
- **Textos:** todos editables directamente en `index.html`.
