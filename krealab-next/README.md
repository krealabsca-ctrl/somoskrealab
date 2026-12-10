# Krealab — Sitio web (Next.js + TypeScript)

Sitio de la agencia **Krealab**, estilo sohub.digital pero con los colores del logo
(azul profundo → cian, gris "LAB"). Migrado a Next.js (App Router) y desplegado en Vercel.

## 🌐 En vivo
**https://krealab-next.vercel.app**

## Stack
- Next.js 16 (App Router) + React 19 + TypeScript
- Fuentes vía `next/font` (Sora + Space Grotesk)
- Sin dependencias de UI extra; CSS propio en `app/globals.css`

## Estructura
```
app/
  layout.tsx      # metadata + fuentes
  page.tsx        # toda la página + animaciones (client)
  globals.css     # estilos y paleta de marca
components/
  Portfolio.tsx   # galería + panel admin con estado React
lib/
  portfolio.ts    # tipos, datos semilla y helpers (localStorage, resize)
```

## Desarrollo
```bash
npm install
npm run dev        # http://localhost:3000
npm run build      # build de producción
```

## Desplegar a Vercel
Ya está vinculado al proyecto `krealab-next`. Para publicar cambios:
```bash
npx vercel --prod --yes      # o: ./node_modules/.bin/vercel --prod --yes
```
Cada despliegue actualiza https://krealab-next.vercel.app

## Portafolio "subir todo lo que se tiene"
Botón **"+ Administrar portafolio"** en la sección Trabajo:
- Sube proyectos (título, cliente, categoría, año, descripción, imagen).
- Las imágenes se redimensionan y se guardan en el navegador (localStorage).
- Filtros por categoría, eliminar, y **Exportar / Importar JSON** para respaldo.

> Los proyectos viven en el navegador donde los subes (no se comparten entre
> visitantes). Para que sean públicos de forma permanente hace falta un backend de
> subida (p. ej. Vercel Blob + base de datos) — siguiente paso opcional.

## Personalizar
- **Colores:** variables `:root` en `app/globals.css`.
- **Textos / contacto / redes:** en `app/page.tsx`.

## Formulario de contacto (modal)
Los botones "Habla con Krealab" / "Empezar un proyecto" abren un modal que envía a
`POST /api/contact`, que manda el correo a **ventas@somoskrealab.com** con [Resend](https://resend.com).

Variables de entorno (Vercel → Settings → Environment Variables):
- `RESEND_API_KEY` — clave de Resend (obligatoria).
- `CONTACT_FROM` — remitente, p. ej. `Krealab Web <contacto@somoskrealab.com>`.
  Requiere verificar el dominio `somoskrealab.com` en Resend; sin eso solo funciona
  el remitente de pruebas `onboarding@resend.dev`, que únicamente entrega al dueño de la cuenta.
- `CONTACT_TO` — opcional, por defecto `ventas@somoskrealab.com`.

Para probar en local crea `.env.local` con esas variables.
